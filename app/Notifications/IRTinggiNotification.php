<?php

namespace App\Notifications;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class IRTinggiNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $namaKecamatan,
        public float  $irValue,
        public string $level,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('IR Tinggi: ' . $this->namaKecamatan)
            ->body(
                'Nilai IR = ' . number_format($this->irValue, 2) .
                ' / 100.000 penduduk (' . strtoupper($this->level) . ')'
            )
            ->when(
                $this->level === 'bahaya',
                fn ($n) => $n->danger(),
                fn ($n) => $n->warning(),
            )
            ->getDatabaseMessage();
    }
}
