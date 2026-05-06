<?php

namespace App\Jobs;

use App\Mail\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProcessOrder implements ShouldQueue
{
    use Queueable;

    protected $order;

    /**
     * Create a new job instance.
     */
    public function __construct($order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->order->update(['status' => 'processing']);

        Log::info('Order processed successfully', [
            'order_id' => $this->order->id,
            'total_price' => $this->order->total_price,
            'status' => $this->order->status,
        ]);

        // Simulate processing time
        sleep(2);

        // Update order status to completed
        $this->order->update(['status' => 'completed']);
        $order = $this->order->load('user', 'items.product');

        // Send email notification

        Mail::to($this->order->user->email)
            ->send(new OrderPlaced($this->order));

        Log::info('Order processed & email sent', [
            'order_id' => $this->order->id,
            'email' => $this->order->user->email,
        ]);
    }
}
