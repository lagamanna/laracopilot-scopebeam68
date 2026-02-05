<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BusController as AdminBusController;
use App\Http\Controllers\Admin\RouteController as AdminRouteController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\AgentController as AdminAgentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Agent\AgentAuthController;
use App\Http\Controllers\Agent\AgentController;
use App\Http\Controllers\Agent\AgentBookingController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search-buses', [BookingController::class, 'searchBuses'])->name('search.buses');
Route::get('/select-seats/{schedule_id}', [BookingController::class, 'selectSeats'])->name('select.seats');
Route::post('/book-ticket', [BookingController::class, 'bookTicket'])->name('book.ticket');
Route::get('/booking-status', [BookingController::class, 'checkStatus'])->name('booking.status');
Route::post('/verify-payment', [PaymentController::class, 'verifyPayment'])->name('verify.payment');
Route::get('/booking-confirmation/{booking_id}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/terms', [HomeController::class, 'terms'])->name('terms');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/refund-policy', [HomeController::class, 'refundPolicy'])->name('refund.policy');

// Admin Authentication
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/buses', [AdminBusController::class, 'index'])->name('admin.buses.index');
Route::get('/admin/buses/create', [AdminBusController::class, 'create'])->name('admin.buses.create');
Route::post('/admin/buses', [AdminBusController::class, 'store'])->name('admin.buses.store');
Route::get('/admin/buses/{id}/edit', [AdminBusController::class, 'edit'])->name('admin.buses.edit');
Route::put('/admin/buses/{id}', [AdminBusController::class, 'update'])->name('admin.buses.update');
Route::delete('/admin/buses/{id}', [AdminBusController::class, 'destroy'])->name('admin.buses.destroy');
Route::get('/admin/routes', [AdminRouteController::class, 'index'])->name('admin.routes.index');
Route::get('/admin/routes/create', [AdminRouteController::class, 'create'])->name('admin.routes.create');
Route::post('/admin/routes', [AdminRouteController::class, 'store'])->name('admin.routes.store');
Route::get('/admin/routes/{id}/edit', [AdminRouteController::class, 'edit'])->name('admin.routes.edit');
Route::put('/admin/routes/{id}', [AdminRouteController::class, 'update'])->name('admin.routes.update');
Route::delete('/admin/routes/{id}', [AdminRouteController::class, 'destroy'])->name('admin.routes.destroy');
Route::get('/admin/schedules', [AdminScheduleController::class, 'index'])->name('admin.schedules.index');
Route::get('/admin/schedules/create', [AdminScheduleController::class, 'create'])->name('admin.schedules.create');
Route::post('/admin/schedules', [AdminScheduleController::class, 'store'])->name('admin.schedules.store');
Route::get('/admin/schedules/{id}/edit', [AdminScheduleController::class, 'edit'])->name('admin.schedules.edit');
Route::put('/admin/schedules/{id}', [AdminScheduleController::class, 'update'])->name('admin.schedules.update');
Route::delete('/admin/schedules/{id}', [AdminScheduleController::class, 'destroy'])->name('admin.schedules.destroy');
Route::get('/admin/agents', [AdminAgentController::class, 'index'])->name('admin.agents.index');
Route::get('/admin/agents/create', [AdminAgentController::class, 'create'])->name('admin.agents.create');
Route::post('/admin/agents', [AdminAgentController::class, 'store'])->name('admin.agents.store');
Route::get('/admin/agents/{id}/edit', [AdminAgentController::class, 'edit'])->name('admin.agents.edit');
Route::put('/admin/agents/{id}', [AdminAgentController::class, 'update'])->name('admin.agents.update');
Route::delete('/admin/agents/{id}', [AdminAgentController::class, 'destroy'])->name('admin.agents.destroy');
Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
Route::get('/admin/payments', [AdminController::class, 'payments'])->name('admin.payments');
Route::get('/admin/settings', [SettingController::class, 'index'])->name('admin.settings');
Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

// Agent Authentication
Route::get('/agent/login', [AgentAuthController::class, 'showLogin'])->name('agent.login');
Route::post('/agent/login', [AgentAuthController::class, 'login']);
Route::post('/agent/logout', [AgentAuthController::class, 'logout'])->name('agent.logout');

// Agent Routes
Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');
Route::get('/agent/create-booking', [AgentBookingController::class, 'create'])->name('agent.booking.create');
Route::get('/agent/search-buses', [AgentBookingController::class, 'searchBuses'])->name('agent.search.buses');
Route::get('/agent/select-seats/{schedule_id}', [AgentBookingController::class, 'selectSeats'])->name('agent.select.seats');
Route::post('/agent/book-ticket', [AgentBookingController::class, 'bookTicket'])->name('agent.book.ticket');
Route::get('/agent/bookings', [AgentBookingController::class, 'index'])->name('agent.bookings');
Route::get('/agent/commissions', [AgentController::class, 'commissions'])->name('agent.commissions');