<?php

namespace App\Console\Commands;

use App\Seller;
use App\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

class NotificationCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $sellers=Seller::where('pan_no','')->where('gst_no','')->where('device_token','!=','')->get();
        $buyers=User::where('pan_no','')->where('gst_no','')->where('device_token','!=','')->get();
        $token='fQNZvXEzRcevQBVkcFD-N8:APA91bFiIb0NabydoMrSUUEfBHITNupPEg2Wuz28RqJ0SnHBWLoovFpBRTVWbShFu6wf53XOWUxDovwlphQ2B_J8jWXuiKOmj8C5pqpIH7THxE4Q1LGmcDAZTXVtdUIfi9FAhG2pvEyJ';
        
        foreach($sellers as $seller)
        {
            $cDate = Carbon::parse($seller->created_at);
            $diffDate= $cDate->diffInDays();

            if($diffDate >15 )
            {
                sendFCM_notification('Plasso plastic','Your trail period is over ,please update your PAN No & GST No',$seller->device_token);
            }
        }

        foreach($buyers as $buyer)
        {
            $cDate = Carbon::parse($buyer->created_at);
            $diffDate= $cDate->diffInDays();
            if($diffDate > 15 )
            {
                sendFCM_notification('Plasso plastic','Your trail period is over ,please update your PAN No & GST No',$buyer->device_token);
            }
        }
           
        
        
       
    }
}
