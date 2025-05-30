<?php

namespace App\Livewire\Order;

use App\Models\Enrollment;
use App\Models\Order;
use Livewire\Component;

class Index extends Component
{
    public $search = '';

    public function render()
    {
        $data = Order::with('users', 'courses')->whereHas('users', function($query){
            $query->where('name', 'like', '%' . $this->search . '%')->orWhere('email', 'like', '%' . $this->search . '%');
        })->get();
        $header = [
            ['key' => 'number', 'label' => '#', 'class' => 'w-1 text-black'],
            ['key' => 'user', 'label' => 'Name', 'class' => ' text-black'],
            ['key' => 'courses.title', 'label' => 'Course', 'class' => 'text-black'],
            ['key' => 'price', 'label' => 'Price', 'class' => 'text-black'],
        ];
        return view('livewire.order.index',[
            'datas' => $data,
            'headers' => $header
        ]);
    }

    public function approve($id)
    {
        $order = Order::find($id);
        $order->status = "confirmed";
        $order->payment_method = "transfer bank";
        $order->save();

        Enrollment::create([
            'user_id'=>$order->user_id,
            'course_id'=>$order->course_id
        ]);
    }
}
