<?php

namespace App\Controllers;

use App\Libraries\Auth;
use App\Libraries\Mailer;
use App\Models\AddressModel;
use App\Models\OrderHistoryModel;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\QuoteModel;
use App\Models\SavedListItemModel;
use App\Models\SavedListModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Customer account area (filter: auth). */
class AccountController extends BaseController
{
    private function uid(): int
    {
        return (int) Auth::id();
    }

    private function myOrder(string $number): array
    {
        $o = model(OrderModel::class)->where('order_number', $number)->where('user_id', $this->uid())->first();
        if (! $o) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $o;
    }

    public function index()
    {
        $db = db_connect();
        $uid = $this->uid();
        return $this->page('account/dashboard', [
            'user'    => auth_user(),
            'orders'  => model(OrderModel::class)->where('user_id', $uid)->orderBy('id', 'DESC')->findAll(5),
            'stats'   => [
                'orders' => $db->table('orders')->where('user_id', $uid)->countAllResults(),
                'spent'  => (float) $db->table('orders')->selectSum('grand_total')->where('user_id', $uid)->whereNotIn('status', ['cancelled', 'refunded'])->get()->getRow()->grand_total,
                'owing'  => (float) $db->table('orders')->selectSum('grand_total')->where('user_id', $uid)->where('payment_method', 'account')->where('payment_status', 'unpaid')->whereNotIn('status', ['cancelled', 'refunded'])->get()->getRow()->grand_total,
                'lists'  => $db->table('saved_lists')->where('user_id', $uid)->countAllResults(),
            ],
            'meta_title' => 'My account | ' . setting('store_name'),
        ]);
    }

    public function orders()
    {
        $m = model(OrderModel::class)->where('user_id', $this->uid())->orderBy('id', 'DESC');
        return $this->page('account/orders', [
            'orders' => $m->paginate(15),
            'pager'  => $m->pager,
            'meta_title' => 'My orders | ' . setting('store_name'),
        ]);
    }

    public function order(string $number)
    {
        $o = $this->myOrder($number);
        return $this->page('account/order', [
            'order'   => $o,
            'items'   => model(OrderItemModel::class)->where('order_id', $o['id'])->findAll(),
            'history' => model(OrderHistoryModel::class)->where('order_id', $o['id'])->orderBy('id')->findAll(),
            'meta_title' => 'Order ' . $o['order_number'],
        ]);
    }

    /** One-click reorder: re-adds every still-available line at today's prices. */
    public function reorder(string $number)
    {
        $o = $this->myOrder($number);
        $added = 0;
        $missing = [];
        foreach (model(OrderItemModel::class)->where('order_id', $o['id'])->findAll() as $it) {
            $opts = array_filter(array_map('intval', explode(',', (string) $it['variant_option_ids'])));
            [$ok] = $it['product_id'] ? $this->cart->add((int) $it['product_id'], $opts, (int) $it['qty']) : [false];
            $ok ? $added++ : $missing[] = $it['product_name'];
        }
        $msg = $added . ' item' . ($added === 1 ? '' : 's') . ' from order ' . $number . ' added to your cart at current prices.';
        if ($missing) {
            $msg .= ' Unavailable: ' . implode(', ', $missing) . '.';
        }
        return redirect()->to('cart')->with($added ? 'success' : 'error', $msg);
    }

    public function addresses()
    {
        return $this->page('account/addresses', [
            'addresses' => model(AddressModel::class)->where('user_id', $this->uid())->orderBy('is_default', 'DESC')->findAll(),
            'edit'      => $this->request->getGet('edit') ? model(AddressModel::class)->where('user_id', $this->uid())->find((int) $this->request->getGet('edit')) : null,
            'meta_title' => 'Address book',
        ]);
    }

    public function saveAddress()
    {
        $rules = [
            'label' => 'permit_empty|max_length[60]', 'recipient' => 'required|max_length[150]', 'company' => 'permit_empty|max_length[150]',
            'phone' => 'permit_empty|max_length[40]', 'line1' => 'required|max_length[200]', 'line2' => 'permit_empty|max_length[200]',
            'city' => 'required|max_length[100]', 'province' => 'required|in_list[' . implode(',', provinces()) . ']',
            'postal_code' => 'required|regex_match[/^\d{4}$/]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $m = model(AddressModel::class);
        $d = $this->validator->getValidated() + ['user_id' => $this->uid(), 'is_default' => $this->request->getPost('is_default') ? 1 : 0];
        if ($d['is_default']) {
            $m->where('user_id', $this->uid())->set('is_default', 0)->update();
        }
        $id = (int) $this->request->getPost('id');
        if ($id && $m->where('user_id', $this->uid())->find($id)) {
            $m->update($id, $d);
        } else {
            if (! $m->where('user_id', $this->uid())->countAllResults()) {
                $d['is_default'] = 1;
            }
            $m->insert($d);
        }
        return redirect()->to('account/addresses')->with('success', 'Address saved.');
    }

    public function deleteAddress(int $id)
    {
        model(AddressModel::class)->where('user_id', $this->uid())->where('id', $id)->delete();
        return redirect()->to('account/addresses')->with('success', 'Address removed.');
    }

    public function profile()
    {
        return $this->page('account/profile', ['user' => auth_user(), 'meta_title' => 'Profile & security']);
    }

    public function saveProfile()
    {
        $uid = $this->uid();
        $rules = [
            'first_name' => 'required|max_length[80]', 'last_name' => 'required|max_length[80]',
            'email' => "required|valid_email|is_unique[users.email,id,{$uid}]",
            'phone' => 'permit_empty|max_length[40]', 'company' => 'permit_empty|max_length[150]',
            'vat_number' => 'permit_empty|regex_match[/^4\d{9}$/]',
        ];
        if (! $this->validate($rules, ['vat_number' => ['regex_match' => 'SA VAT numbers are 10 digits starting with 4.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $d = $this->validator->getValidated();
        $d['email'] = strtolower($d['email']);
        $d['marketing_opt_in'] = $this->request->getPost('marketing') ? 1 : 0;
        model(UserModel::class)->update($uid, $d);
        return redirect()->to('account/profile')->with('success', 'Profile updated.');
    }

    public function savePassword()
    {
        $user = auth_user();
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Your current password is incorrect.');
        }
        if (! $this->validate(['password' => 'required|min_length[8]', 'password_confirm' => 'required|matches[password]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->update($user['id'], ['password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        return redirect()->to('account/profile')->with('success', 'Password changed.');
    }

    /** Apply for a 30-day business (pay-on-account) facility. */
    public function applyAccount()
    {
        $user = auth_user();
        if ($user['account_status'] !== 'none') {
            return redirect()->to('account');
        }
        if (! $user['company']) {
            return redirect()->to('account/profile')->with('error', 'Please add your company name (and VAT number if registered) first.');
        }
        model(UserModel::class)->update($user['id'], ['account_status' => 'pending']);
        Mailer::admin('Business account application: ' . $user['company'], 'admin_account_application', ['user' => $user]);
        return redirect()->to('account')->with('success', 'Application received — our credit team will be in touch within 2 business days.');
    }

    // ---------------- saved lists ----------------

    private function myList(int $id): array
    {
        $l = model(SavedListModel::class)->where('user_id', $this->uid())->find($id);
        if (! $l) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $l;
    }

    public function lists()
    {
        $db = db_connect();
        $lists = $db->table('saved_lists l')->select('l.*, (SELECT COUNT(*) FROM ' . $db->prefixTable('saved_list_items') . ' i WHERE i.list_id = l.id) AS item_count', false)
            ->where('l.user_id', $this->uid())->orderBy('l.updated_at', 'DESC')->get()->getResultArray();
        return $this->page('account/lists', ['lists' => $lists, 'meta_title' => 'Saved order lists']);
    }

    public function createList()
    {
        $name = trim((string) $this->request->getPost('name'));
        if ($name === '') {
            return redirect()->back()->with('error', 'Give your list a name, e.g. “Branch 3 monthly”.');
        }
        $id = model(SavedListModel::class)->insert(['user_id' => $this->uid(), 'name' => mb_substr($name, 0, 120)], true);
        return redirect()->to('account/lists/' . $id)->with('success', 'List created.');
    }

    public function listFromCart()
    {
        $sum = $this->cart->summary(false);
        if (! $sum['lines']) {
            return redirect()->to('cart')->with('error', 'Your cart is empty.');
        }
        $name = trim((string) $this->request->getPost('name')) ?: 'Order list ' . date('j M Y');
        $id = model(SavedListModel::class)->insert(['user_id' => $this->uid(), 'name' => mb_substr($name, 0, 120)], true);
        foreach ($sum['lines'] as $l) {
            model(SavedListItemModel::class)->insert(['list_id' => $id, 'product_id' => $l['product_id'], 'variant_option_ids' => implode(',', $l['option_ids']), 'qty' => $l['qty']]);
        }
        return redirect()->to('account/lists/' . $id)->with('success', 'Cart saved as “' . $name . '”. Reorder it any time in one click.');
    }

    public function list(int $id)
    {
        $list = $this->myList($id);
        $rows = model(SavedListItemModel::class)->where('list_id', $id)->findAll();
        $products = array_column($this->catalog->findMany(array_column($rows, 'product_id'), false), null, 'id');
        $items = [];
        $total = 0;
        foreach ($rows as $r) {
            $p = $products[$r['product_id']] ?? null;
            if (! $p) {
                continue;
            }
            $price = $this->catalog->priceFor($p, explode(',', (string) $r['variant_option_ids']));
            $items[] = ['row' => $r, 'p' => $p, 'price' => $price, 'line' => $price['unit_price'] * $r['qty']];
            $total += $price['unit_price'] * $r['qty'];
        }
        return $this->page('account/list', [
            'list' => $list, 'items' => $items, 'total' => $total,
            'all'  => $this->catalog->search(['sort' => 'name'], 1, 500)['items'],
            'meta_title' => $list['name'],
        ]);
    }

    public function listAddItem(int $id)
    {
        $this->myList($id);
        $pid = (int) $this->request->getPost('product_id');
        $p   = $this->catalog->find($pid);
        if (! $p) {
            return redirect()->back()->with('error', 'Choose a product.');
        }
        $price = $this->catalog->priceFor($p, array_filter((array) $this->request->getPost('options')));
        model(SavedListItemModel::class)->insert(['list_id' => $id, 'product_id' => $pid, 'variant_option_ids' => implode(',', $price['option_ids']), 'qty' => max(1, (int) $this->request->getPost('qty'))]);
        model(SavedListModel::class)->update($id, ['updated_at' => now_dt()]);
        return redirect()->to('account/lists/' . $id)->with('success', $p['name'] . ' added to the list.');
    }

    public function listUpdate(int $id)
    {
        $this->myList($id);
        $m = model(SavedListItemModel::class);
        foreach ((array) $this->request->getPost('qty') as $itemId => $qty) {
            $qty = (int) $qty;
            $qty <= 0 ? $m->where('list_id', $id)->where('id', (int) $itemId)->delete()
                      : $m->where('list_id', $id)->where('id', (int) $itemId)->set('qty', min(999, $qty))->update();
        }
        if ($name = trim((string) $this->request->getPost('name'))) {
            model(SavedListModel::class)->update($id, ['name' => mb_substr($name, 0, 120)]);
        }
        return redirect()->to('account/lists/' . $id)->with('success', 'List updated.');
    }

    public function listToCart(int $id)
    {
        $list = $this->myList($id);
        if ($list['is_bundle']) {
            $lines = array_map(static fn ($r) => [
                'product_id' => (int) $r['product_id'], 'qty' => (int) $r['qty'],
                'option_ids' => array_filter(array_map('intval', explode(',', (string) $r['variant_option_ids']))),
            ], model(SavedListItemModel::class)->where('list_id', $id)->findAll());
            [$ok, $msg] = $this->cart->addBundle($list['name'], $lines);
            return redirect()->to($ok ? 'cart' : 'account/lists/' . $id)->with($ok ? 'success' : 'error', $msg);
        }
        $added = 0;
        foreach (model(SavedListItemModel::class)->where('list_id', $id)->findAll() as $r) {
            [$ok] = $this->cart->add((int) $r['product_id'], array_filter(array_map('intval', explode(',', (string) $r['variant_option_ids']))), (int) $r['qty']);
            $added += $ok ? 1 : 0;
        }
        return redirect()->to('cart')->with('success', $added . ' product line' . ($added === 1 ? '' : 's') . ' added from your list.');
    }

    public function deleteList(int $id)
    {
        $this->myList($id);
        model(SavedListModel::class)->delete($id);
        return redirect()->to('account/lists')->with('success', 'List deleted.');
    }

    public function quotes()
    {
        $u = auth_user();
        return $this->page('account/quotes', [
            'quotes' => model(QuoteModel::class)->groupStart()->where('user_id', $u['id'])->orWhere('email', $u['email'])->groupEnd()->orderBy('id', 'DESC')->findAll(),
            'meta_title' => 'My quotes',
        ]);
    }
}
