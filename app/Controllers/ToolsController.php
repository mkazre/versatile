<?php

namespace App\Controllers;

use App\Libraries\Browsing;
use App\Libraries\KitBuilder;
use App\Libraries\Wishlist;
use App\Models\StockNotificationModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Versatile feature pages: quick order, kit builder, dilution calculator, SDS library, compare, wishlist. */
class ToolsController extends BaseController
{
    public function quickOrder()
    {
        $products = $this->catalog->search([], 1, 500)['items'];
        usort($products, static fn ($a, $b) => strcmp($a['category_name'] . $a['name'], $b['category_name'] . $b['name']));
        return $this->page('tools/quick_order', [
            'products'   => $products,
            'meta_title' => 'Quick order pad | ' . setting('store_name'),
        ]);
    }

    public function kitBuilder()
    {
        $facility = (string) $this->request->getGet('facility');
        $people   = (int) ($this->request->getGet('people') ?: 25);
        $lines    = $facility ? KitBuilder::build($facility, $people) : [];
        return $this->page('tools/kit_builder', [
            'facilities' => KitBuilder::facilities(),
            'facility'   => $facility,
            'people'     => $people,
            'lines'      => $lines,
            'total'      => array_sum(array_column($lines, 'line_total')),
            'meta_title' => 'Facility kit builder | ' . setting('store_name'),
        ]);
    }

    public function kitAdd()
    {
        $lines = KitBuilder::build((string) $this->request->getPost('facility'), (int) $this->request->getPost('people'));
        $added = 0;
        foreach ($lines as $l) {
            [$ok] = $this->cart->add((int) $l['product']['id'], $l['option_ids'], $l['qty']);
            $added += $ok ? 1 : 0;
        }
        return redirect()->to('cart')->with($added ? 'success' : 'error', $added ? "Your facility kit ($added products) has been added to the cart. Adjust quantities as needed." : 'Could not add the kit.');
    }

    public function dilution()
    {
        $products = array_values(array_filter($this->catalog->search(['concentrate' => 1], 1, 200)['items'], static fn ($p) => $p['dilution_min']));
        return $this->page('tools/dilution', [
            'products'   => $products,
            'selected'   => (int) $this->request->getGet('product'),
            'meta_title' => 'Dilution & cost-per-litre calculator | ' . setting('store_name'),
        ]);
    }

    public function sds()
    {
        $q = trim((string) $this->request->getGet('q'));
        $f = $q ? ['q' => $q] : [];
        $products = $this->catalog->search($f + ['sort' => 'name'], 1, 500)['items'];
        return $this->page('tools/sds', [
            'products'   => $products,
            'q'          => $q,
            'meta_title' => 'Safety Data Sheets (SDS) library | ' . setting('store_name'),
        ]);
    }

    public function sdsDownload(int $id)
    {
        $p = $this->catalog->find($id);
        if (! $p || ! $p['sds_file_path']) {
            return redirect()->to('contact?topic=' . urlencode('Product / SDS question'))
                ->with('info', 'The SDS for this product is available on request — send us a message and we will email it to you.');
        }
        if (preg_match('#^https?://#', $p['sds_file_path'])) {
            return redirect()->to($p['sds_file_path']);
        }
        $file = FCPATH . ltrim($p['sds_file_path'], '/');
        if (! is_file($file)) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $this->response->download($file, null)->setFileName(url_title($p['name'], '-', true) . '-SDS.pdf');
    }

    public function compare()
    {
        return $this->page('tools/compare', [
            'products'   => $this->catalog->findMany(Browsing::compareIds()),
            'meta_title' => 'Compare products | ' . setting('store_name'),
        ]);
    }

    public function compareToggle()
    {
        $id = (int) $this->request->getPost('product_id');
        if (! $this->catalog->find($id)) {
            return $this->respond(false, 'Product not found.');
        }
        [$state, $msg] = Browsing::toggleCompare($id);
        return $this->respond(true, $msg, ['in_compare' => $state, 'compare_count' => count(Browsing::compareIds())]);
    }

    public function wishlist()
    {
        return $this->page('tools/wishlist', [
            'products'   => $this->catalog->findMany((new Wishlist())->ids()),
            'meta_title' => 'Wishlist | ' . setting('store_name'),
        ]);
    }

    public function wishlistToggle()
    {
        $id = (int) $this->request->getPost('product_id');
        if (! $this->catalog->find($id)) {
            return $this->respond(false, 'Product not found.');
        }
        $saved = (new Wishlist())->toggle($id);
        return $this->respond(true, $saved ? 'Saved to your wishlist.' : 'Removed from your wishlist.', ['saved' => $saved, 'wish_count' => count((new Wishlist())->ids())]);
    }

    /** Back-in-stock notification sign-up. */
    public function stockAlert()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $pid   = (int) $this->request->getPost('product_id');
        $opt   = (int) $this->request->getPost('option_id') ?: null;
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! $this->catalog->find($pid)) {
            return $this->respond(false, 'Please enter a valid email address.');
        }
        $m = model(StockNotificationModel::class);
        $exists = $m->where('product_id', $pid)->where('email', $email)->where('notified_at', null)->first();
        if (! $exists) {
            $m->insert(['product_id' => $pid, 'variant_option_id' => $opt, 'email' => $email, 'created_at' => now_dt()]);
        }
        return $this->respond(true, "We'll email you as soon as it's back in stock.");
    }
}
