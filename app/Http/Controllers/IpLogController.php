<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IpLog;
use Illuminate\Support\Facades\Validator;

class IpLogController extends Controller
{
    public function storeIpLog(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'nullable|exists:users,id',
            'ip' => 'required|string',
            'country' => 'required|string',
            'city' => 'required|string',
            'userAgent' => 'required|string',
            'device' => 'required|string',
            'operatingSystem' => 'required|string',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
    
        try {
            $ipLog = IpLog::create([
                'user_id' => $request->user_id,
                'ip' => $request->ip,
                'country' => $request->country,
                'city' => $request->city,
                'userAgent' => $request->userAgent,
                'device' => $request->device,
                'operatingSystem' => $request->operatingSystem,
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'Datos de geolocalización guardados correctamente.',
                'data' => $ipLog,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar los datos de geolocalización.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
