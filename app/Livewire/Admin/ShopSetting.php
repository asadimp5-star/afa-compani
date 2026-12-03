<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;

class ShopSetting extends Component
{
    public $tax_percent;
    public $shipping_cost;
    public $free_shipping;

    public function mount()
    {
        $this->tax_percent = (float) Setting::get('tax_precent, 10');
        $this->shipping_cost = (int) Setting::get('shipping_cost', 50000);
        $this->free_shipping  = (int) Setting::get('free_shipping', 5000000);
    }
    public function save()
    {
        $this->validate([
            'tax_percent'=> 'required|numeric|',
            'shipping_cost'=> 'required|numeric|',
            'free_shipping'=> 'required|numeric|',
        ]);
        
        Setting::set('tax_percent', $this->tax_percent);
        Setting::set('shipping_cost', $this->shipping_cost);
        Setting::set('free_shipping', $this->free_shipping);

        session()->flush('success','تنظیمات ذخیره شد');
    }

    
    
    public function render()
    {
        return view('livewire.admin.shop-setting');
    }
}
