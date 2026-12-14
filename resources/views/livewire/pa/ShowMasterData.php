<?php

namespace App\Http\Livewire\Pa;

use Livewire\Component;
use App\Models\Mahasiswa;

class ShowMasterData extends Component
{
    public $mahasiswa;

    public function mount($mhs_id)
    {
        $paId = auth()->user()->pembimbing_akademik_id;

        // Pastikan PA hanya bisa membuka mahasiswa bimbingannya sendiri.
        $this->mahasiswa = Mahasiswa::with('mou')
            ->where('mhs_id', $mhs_id)
            ->where('pembimbing_akademik_id', $paId)
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.pa.show-master-data')
            ->extends('layouts.app');
    }
}