<?php

namespace App\Console\Commands;

use App\Models\Beach;
use App\Models\Invoice;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CheckInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check beaches and create invoices when the interval time arrives';


    /**
     * Execute the console command.
     */
    public function handle()
    {

        $beaches = Beach::with('invoiceInterval')->get();

        foreach ($beaches as $beach) {
            $interval = $beach->invoiceInterval;

            if (!$interval) {
                $this->info("No invoice interval found for beach: {$beach->name}");
                continue;
            }

            $nextInvoiceDate = Carbon::parse($interval->next_invoice_date);
            $today = Carbon::today();

            if ($nextInvoiceDate->isToday() || $nextInvoiceDate->isPast()) {

                $invoiceData = $this->calculateInvoiceData($beach->id);

                $invoice = Invoice::create([
                    'beach_id' => $beach->id,
                    'total_price' => $invoiceData['total_price'],
                    'commission_price' => $invoiceData['commission_price'],
                    'reservation_count' => $invoiceData['reservation_count'],
                    'commission_rate' =>$invoiceData['commission_rate'],
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'status' => 'pending',
                ]);


                Reservation::where('beach_id', $beach->id)
                    ->whereNull('invoice_id')
                    ->update(['invoice_id' => $invoice->id]);

                $interval->next_invoice_date = $nextInvoiceDate->addDays($interval->interval_days);
                $interval->last_invoice_generated_at = $today;
                $interval->save();

                $this->info("Invoice created for beach: {$beach->name}");
            }
        }

        $this->info('Invoice checking and creation completed.');
    }

    private function calculateInvoiceData($id)
    {
        $data = Reservation::where('beach_id', $id)
            ->whereNull('invoice_id')
            ->selectRaw('
                SUM(total_price) as total_price,
                COUNT(*) as reservation_count,
                SUM(total_price * (commission_rate / 100)) as commission_price
            ')
            ->first();
    
        return [
            'total_price' => $data->total_price ?? 0,
            'reservation_count' => $data->reservation_count ?? 0,
            'commission_price' => $data->commission_price ?? 0,
            'commission_rate' => $data->commission_rate ?? 0,
        ];
    }
    

    private function generateInvoiceNumber()
    {
        $prefix = 'INV';
        $lastInvoice = Invoice::where('invoice_number', 'LIKE', $prefix . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastInvoice) {

            $lastInvoiceNumber = intval(substr($lastInvoice->invoice_number, strlen($prefix)));
            $newInvoiceNumber = $lastInvoiceNumber + 1;
        } else {

            $newInvoiceNumber = 1;
        }

        $invoiceNumber = $prefix . str_pad($newInvoiceNumber, 4, '0', STR_PAD_LEFT);

        return $invoiceNumber;
    }
}
