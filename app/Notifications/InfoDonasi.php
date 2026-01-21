<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InfoDonasi extends Notification
{
    use Queueable;
    public $dataDonasi;

    public function __construct($data)
    {
        $this->dataDonasi = $data;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title'   => $this->dataDonasi['title'],
            'pesan'   => $this->dataDonasi['pesan'],
            'lokasi'  => $this->dataDonasi['lokasi'],
            'tanggal' => $this->dataDonasi['tanggal'],
            'jam'     => $this->dataDonasi['jam']
        ];
    }
}