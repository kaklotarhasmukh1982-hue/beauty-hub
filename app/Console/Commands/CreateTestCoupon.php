<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Coupon;
use Carbon\Carbon;

class CreateTestCoupon extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-test-coupon';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create test coupons for development';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Check if test coupons already exist
        if (Coupon::where('code', 'WELCOME50')->exists()) {
            $this->info('✅ Test coupons already exist!');
            return;
        }

        // Create fixed discount coupon
        Coupon::create([
            'code' => 'WELCOME50',
            'type' => 'fixed',
            'value' => 500,
            'min_amount' => 1000,
            'expiry_date' => Carbon::now()->addMonths(3),
            'status' => true
        ]);
        $this->info('✅ Created coupon: WELCOME50 (₹500 off, min ₹1000)');

        // Create percentage discount coupon
        Coupon::create([
            'code' => 'SUMMER20',
            'type' => 'percent',
            'value' => 20,
            'min_amount' => 2000,
            'expiry_date' => Carbon::now()->addMonths(2),
            'status' => true
        ]);
        $this->info('✅ Created coupon: SUMMER20 (20% off, min ₹2000)');

        // Create another fixed coupon
        Coupon::create([
            'code' => 'FLAT100',
            'type' => 'fixed',
            'value' => 100,
            'min_amount' => 500,
            'expiry_date' => Carbon::now()->addMonth(),
            'status' => true
        ]);
        $this->info('✅ Created coupon: FLAT100 (₹100 off, min ₹500)');

        $this->newLine();
        $this->info('📋 Test Coupons Created Successfully!');
        $this->info('Test the system with these coupon codes:');
        $this->table(
            ['Code', 'Type', 'Value', 'Min Amount', 'Expires'],
            [
                ['WELCOME50', 'Fixed (₹)', 500, '₹1000', Carbon::now()->addMonths(3)->format('d-m-Y')],
                ['SUMMER20', 'Percentage (%)', 20, '₹2000', Carbon::now()->addMonths(2)->format('d-m-Y')],
                ['FLAT100', 'Fixed (₹)', 100, '₹500', Carbon::now()->addMonth()->format('d-m-Y')],
            ]
        );
    }
}
