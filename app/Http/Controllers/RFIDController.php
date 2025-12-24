<?php

namespace App\Http\Controllers;

use App\Models\Rfid;
use Illuminate\Http\Request;

class RfidController extends Controller
{
    // =========================
    // VIEW (BROWSER)
    // =========================
    public function index()
    {
        // PAKAI KOLOM YANG BENAR
        $rfids = Rfid::orderBy('id', 'desc')->get();
        return view('rfidview', compact('rfids'));
    }

    // =========================
    // API (ESP8266)
    // =========================
    public function updateTag(Request $request)
    {
        $uid = strtoupper(trim($request->rfid_tag));

        $name = $this->mapUidToName($uid);

        $rfid = Rfid::create([
            'rfid_tag' => $uid,
            'name' => $name
        ]);

        return response()->json([
            'success' => true,
            'name' => $name,
            'rfid_tag' => $uid
        ]);
    }


    // =========================
    // API CHECK
    // =========================
    public function checkUser(Request $request)
    {
        $validated = $request->validate([
            'rfid_tag' => 'required|string'
        ]);

        $rfidTag = strtoupper(trim($validated['rfid_tag']));
        $exists = Rfid::where('rfid_tag', $rfidTag)->exists();

        return response()->json([
            'success' => true,
            'registered' => $exists,
            'rfid_tag' => $rfidTag
        ], 200);
    }

    private function mapUidToName(string $uid): string
    {
        return match ($uid) {
            'AD 4F 33 06' => 'Wendi ilyasa',
            '11 4C 14 16' => 'Wulan',
            'D1 D4 6B 53' => 'Silvani',
            '01 F9 14 16' => 'Risman Nurrizki',
            'D0 4B 83 5F' => 'Fitri',
            default => 'Tidak Dikenal',
        };
    }

}
