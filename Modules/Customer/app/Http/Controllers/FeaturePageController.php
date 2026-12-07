<?php

namespace Modules\Customer\Http\Controllers;

use Illuminate\View\View;

final class FeaturePageController
{
    public function ebookLibrary(): View { return $this->render('ebook_library', 'My eBook Library'); }
    public function lists(): View { return $this->render('lists', 'My Lists'); }
    public function bookshelf(): View { return $this->render('bookshelf', 'My Bookshelf'); }
    public function interests(): View { return $this->render('interests', 'My Interests'); }
    public function wallet(): View { return $this->render('wallet', 'My Wallet Balance'); }
    public function points(): View { return $this->render('points', 'My Points'); }
    public function followingAuthors(): View { return $this->render('following_authors', 'My Following Authors'); }
    public function courses(): View { return $this->render('courses', 'My Courses'); }
    public function vouchers(): View { return $this->render('vouchers', 'Apply Voucher'); }
    public function paymentMethods(): View { return $this->render('saved_payment_methods', 'Saved Payment Methods'); }

    private function render(string $feature, string $title): View
    {
        abort_unless(config("customer.features.{$feature}", false), 404);

        return view('customer::features.show', compact('feature', 'title'));
    }
}
