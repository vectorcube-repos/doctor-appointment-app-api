<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Speciality;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Operations Overview';

    protected ?string $description = 'A quick snapshot of specialties, doctors, and appointment activity.';

    protected string $view = 'filament.widgets.appointment-stats-overview';

    protected function getStats(): array
    {
        return [
            Stat::make('Specialities', Speciality::query()->count())
                ->icon('heroicon-m-rectangle-stack')
                ->description('Configured departments')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('primary')
                ->extraAttributes(['class' => 'dashboard-stat-card dashboard-stat-card-primary']),
            Stat::make('Doctors', Doctor::query()->where('status', 1)->count())
                ->icon('heroicon-m-user-group')
                ->description('Currently available doctors')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->extraAttributes(['class' => 'dashboard-stat-card dashboard-stat-card-success']),
            Stat::make('Total Appointments', Appointment::query()->count())
                ->icon('heroicon-m-calendar-days')
                ->description('All recorded bookings')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info')
                ->extraAttributes(['class' => 'dashboard-stat-card dashboard-stat-card-info']),
            Stat::make('Pending Appointments', Appointment::query()->where('status', 'pending')->count())
                ->icon('heroicon-m-clock')
                ->description('Waiting for confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->extraAttributes(['class' => 'dashboard-stat-card dashboard-stat-card-warning']),
        ];
    }
}
