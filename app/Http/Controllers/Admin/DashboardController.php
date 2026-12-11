<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactSubmission;
use App\Models\Room;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\Service;
use App\Models\OfferBanner;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
    {
        // ==================== STATS ====================
        $totalRooms = Room::where('is_active', true)->count();

        // Total physical rooms (sum of total_rooms field)
        $totalPhysicalRooms = Room::where('is_active', true)->sum('total_rooms');

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $checkedInBookings = Booking::where('status', 'checked_in')->count();

        $checkedOutBookings = Booking::where('status', 'checked_out')->count();

        $cancelledBookings = Booking::where('status', 'cancelled')->count();

        $refundedBookings = Booking::where('status', 'refunded')->count();

        $contactMessages = ContactSubmission::count();

        $unreadMessages = ContactSubmission::where('is_read', false)->count();

        // ==================== RECENT DATA ====================
        $recentBookings = Booking::with(['room', 'ratePlan'])
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        $recentMessages = ContactSubmission::orderByDesc('created_at')
            ->take(5)
            ->get();

        // ==================== EXTRA STATS ====================
        $totalBlogs = Blog::where('is_active', true)->count();
        $totalGallery = Gallery::where('is_active', true)->count();
        $totalActivities = Activity::where('is_active', true)->count();
        $totalServices = Service::where('is_active', true)->count();
        $totalBanners = OfferBanner::where('is_active', true)->count();

        // Today's stats
        $todayCheckins = Booking::whereDate('checkin', today())
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->count();

        $todayCheckouts = Booking::whereDate('checkout', today())
            ->whereIn('status', ['checked_in', 'checked_out'])
            ->count();

        // Booking revenue (confirmed + checked_in only)
        $totalRevenue = Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->sum('total_amount');

        $pendingRevenue = Booking::where('status', 'pending')
            ->sum('total_amount');
        // ==================== UPCOMING CHECK-INS (NEXT 7 DAYS) ====================
        $upcomingCheckins = Booking::with('room')
            ->whereBetween('checkin', [today(), today()->addDays(7)])
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('checkin')
            ->take(6)
            ->get();

        // ==================== REVENUE TREND — LAST 30 DAYS ====================
        $revenueTrend = Booking::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as total')
        )
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out', 'completed'])
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $revenueChart = [];
        $revenueLabels = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i)->format('Y-m-d');
            $revenueLabels[] = now()->subDays($i)->format('d M');
            $revenueChart[] = round((float) ($revenueTrend[$day] ?? 0), 2);
        }

        // ==================== BOOKINGS TREND — LAST 30 DAYS ====================
        $bookingTrend = Booking::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->where('created_at', '>=', now()->subDays(29)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $bookingChart = [];
        for ($i = 29; $i >= 0; $i--) {
            $day = now()->subDays($i)->format('Y-m-d');
            $bookingChart[] = (int) ($bookingTrend[$day] ?? 0);
        }
        return view('backend.dashboard', compact(
            // Stats cards
            'totalRooms',
            'totalPhysicalRooms',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'checkedInBookings',
            'checkedOutBookings',
            'cancelledBookings',
            'refundedBookings',
            'contactMessages',
            'unreadMessages',

            // Recent
            'recentBookings',
            'recentMessages',

            // Extras
            'totalBlogs',
            'totalGallery',
            'totalActivities',
            'totalServices',
            'totalBanners',

            // Today
            'todayCheckins',
            'todayCheckouts',

            // Revenue
            'totalRevenue',
            'pendingRevenue',
            'upcomingCheckins',
            'revenueLabels',
            'revenueChart',
            'bookingChart',
        ));
    }
}
