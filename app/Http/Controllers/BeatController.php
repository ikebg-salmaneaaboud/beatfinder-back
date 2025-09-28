<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beat;

class BeatController extends Controller
{
    public function index()
    {
        $beats = Beat::with('producer.user:id,name')->get()->map(function ($beat) {
            return [
                'id' => $beat->id,
                'title' => $beat->title,
                'cover' => $beat->cover,
                'genre' => $beat->genre,
                'bpm' => $beat->bpm,
                'key' => $beat->key,
                'mp3_file' => $beat->mp3_file,
                'wav_file' => $beat->wav_file,
                'producer_id' => $beat->producer_id,
                'status' => $beat->status,
                'created_at' => $beat->created_at,
                'updated_at' => $beat->updated_at,
                'user' => $beat->producer->user 
            ];
        });

        return response()->json($beats);
    }

    public function uploadBeat(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'cover' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'bpm' => 'required|integer',
            'key' => 'nullable|string|max:50',
            'mp3_file' => 'required|string|max:255',
            'wav_file' => 'required|string|max:255',
        ]);

        $beat = Beat::create([
            'title' => $request->title,
            'cover' => $request->cover,
            'genre' => $request->genre,
            'bpm' => $request->bpm,
            'key' => $request->key,
            'mp3_file' => $request->mp3_file,
            'wav_file' => $request->wav_file,
            'producer_id' => $request->user()->id,
            'status' => 'available',
        ]);

        return response()->json(['message' => 'Beat subido correctamente', 'beat' => $beat], 201);
    }

    public function myBeats(Request $request)
    {
        $beats = Beat::where('producer_id', $request->user()->id)->get();
        return response()->json($beats);
    }

    public function getBeat($id) {
        $beat = Beat::with('producer.user:id,name')
            ->where('id', $id)
            ->first(); // Obtener el primer resultado directamente
    
        if ($beat) {
            $formattedBeat = [
                'id' => $beat->id,
                'title' => $beat->title,
                'cover' => $beat->cover,
                'genre' => $beat->genre,
                'bpm' => $beat->bpm,
                'key' => $beat->key,
                'mp3_file' => $beat->mp3_file,
                'wav_file' => $beat->wav_file,
                'producer_id' => $beat->producer_id,
                'status' => $beat->status,
                'created_at' => $beat->created_at,
                'updated_at' => $beat->updated_at,
                'user' => $beat->producer->user // Relación con el usuario del productor
            ];
    
            return response()->json($formattedBeat);
        }
    
        return response()->json(['message' => 'Beat no encontrado.'], 404);
    }
    

    public function updateBeatStatus(Request $request, $id)
    {
        $beat = Beat::findOrFail($id);
        $status = $request->input('status'); // e.g., 'available' or 'not_available'

        $beat->status = $status;
        $beat->save();

        return response()->json(['message' => 'Beat status updated successfully', 'beat' => $beat]);
    }


    public function purchaseBeat(Request $request)
    {
        
    }

}