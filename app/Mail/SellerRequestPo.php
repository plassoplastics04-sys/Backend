<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SellerRequestPo extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($requestLogs,$paymentSchedules, $deliverySchedules)
    {
        $this->requestLogs = $requestLogs;
        $this->paymentSchedules = $paymentSchedules;
        $this->deliverySchedules = $deliverySchedules;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('admin.email_template.seller-request-po')->with(['requestLogs' => $this->requestLogs, 'paymentSchedules' => $this->paymentSchedules,'deliverySchedules' => $this->deliverySchedules]);
    }
}
