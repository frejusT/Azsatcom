<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\PackageSale;
use Illuminate\Console\Command;

class DailyQuote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'quote:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Respectively send an exclusive quote to everyone daily via email.';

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
        $current_timestamp = Carbon::now()->toDateTimeString();
        $saveHistory = PackageSale::where([['subscription_ends_on', '<', (Carbon::now()->add(8, 'hours'))->toDateTimeString()], 
        ['reminder_has_past', '=', false]])->orderBy('id', 'desc')->get();
        if(isset($saveHistory)){
            foreach($saveHistory as $toBeUpdate){
                $packageFinale = PackageSale::find($toBeUpdate->id);
                $packageFinale->update(['reminder_has_past'=>true]);
                $this->info('Successfully update of daily Reminder Done.');
            }
        }
    }
}
