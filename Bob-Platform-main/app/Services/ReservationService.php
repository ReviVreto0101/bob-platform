<?php

namespace App\Services;

use App\Models\Reservation;
use App\Models\User;
use App\Enums\UmbrellaStatus;
use App\Models\Beach;
use App\Models\BeachCommission;
use App\Models\Umbrella;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Exception;

class ReservationService
{
    /**
     * Create a new reservation with associated umbrellas.
     *
     * @param array $data
     * @return Reservation
     * @throws Exception
     */
    public function createReservation(array $data): Reservation
    {

        DB::beginTransaction();

        try {
            // Get the logged-in user from Sentinel
            $user = Sentinel::check();

            // Validate the user's existence if user_id is provided
            if (!$user && isset($data['user_id'])) {
                $user = User::find($data['user_id']);
                if (!$user) {
                    throw new Exception("User not found.");
                }
            }

            $userId = $user ? $user->id : null;

            $beach_id = $data['umbrellas'][0]['beach_id'];
            $commission_rate = BeachCommission::where('beach_id', $beach_id)->value('commission');

            $commission_price = 0;
            if ($commission_rate) {

                $commission_price = $data['total_price'] * ($commission_rate / 100);
            }

            $reservationNumber = $this->generateReservationNumber();
            $reservation = Reservation::create([
                'user_id' => $userId,
                'beach_id' => $beach_id,
                'reservation_number' => $reservationNumber,
                'name' => $data['name'],
                'lastname' => $data['lastname'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'arrive_time' => $data['arrive_time'],
                'promo_code' => $data['promo_code'] ?? null,
                'cash_pay' => $data['cashPay'] ?? false,
                'credit_card_pay' => $data['creditCardPay'] ?? false,
                'status' => 'pending',
                'commission_rate' => $commission_rate ?? 00,
                'commission_price' => $commission_price,
                'total_price' => $data['total_price'] ?? null,
            ]);
            Log::info($reservation);

            // Insert reserved umbrella records for each umbrella
            if (isset($data['umbrellas']) && !empty($data['umbrellas'])) {
                $reservationUmbrellas = [];
                foreach ($data['umbrellas'] as $umbrella) {
                    // Check if each umbrella has a unique date range
                    if (!isset($umbrella['date_range'])) {
                        throw new Exception("Date range is required for each umbrella.");
                    }

                    // Parse date range for each umbrella
                    $dates = explode(' - ', $umbrella['date_range']);
                    $startDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($dates[0]))->format('Y-m-d');
                    $endDate = \Carbon\Carbon::createFromFormat('m/d/Y', trim($dates[1]))->format('Y-m-d');

                    Log::info($umbrella['beach_id']);
                    Log::info($umbrella['umbrella_id']);

                    $reservationUmbrellas[] = [
                        'reservation_id' => $reservation->id,
                        'beach_id' => $umbrella['beach_id'],
                        'umbrella_id' => $umbrella['umbrella_id'],
                        'umbrella_number' => $umbrella['umbrella_number'],
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'price' =>  $umbrella['price'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                // Insert all umbrella data at once
                DB::table('reservation_umbrella')->insert($reservationUmbrellas);
            } else {
                throw new Exception("Umbrella data is required for reservation.");
            }

            // Update umbrella status
            foreach ($reservationUmbrellas as $umbrella) {
                $umbrellaRecord = Umbrella::find($umbrella['umbrella_id']);
                if ($umbrellaRecord) {
                    $umbrellaRecord->status = UmbrellaStatus::RESERVED;
                    $umbrellaRecord->save();
                }
            }

            DB::commit();
            $reservation->load('reservationUmbrella');
            return $reservation;
        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Error creating reservation: ' . $e->getMessage());
            throw $e;
        }
    }


    public function generateReservationNumber(): string
    {
        // Get the latest reservation number
        $lastReservation = Reservation::latest('id')->first();

        if ($lastReservation && preg_match('/RES-(\d+)/', $lastReservation->reservation_number, $matches)) {
            $nextNumber = intval($matches[1]) + 1;
        } else {
            $nextNumber = 1;
        }

        return 'RES-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

}
