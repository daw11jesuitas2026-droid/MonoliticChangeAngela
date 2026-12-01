<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(){
        return response()->json(['message' => 'Users', 'data' => User::all()], 200);
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->messages(), 400);
        }
        $user = User::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        return response()->json(['message' => 'User Created', 'data' => $user], 200);
    }

    public function show(User $user)
    {
        return response()->json(['message' => '', 'data' => $user], 200);
    }
    public function listPeticiones ($id){
        $user = User::findOrFail($id);
        $peticiones = $user->peticiones()->get();
        return response()->json(['message'=>'Peticiones','data'=>$peticiones],201);
    }
    public function listUsuarios($id): \Illuminate\Http\JsonResponse
    {
        $user = User::findOrFail($id);
        return response()->json(['message' => 'Usuarios encontrados', 'data' =>$user], 201);
    }
    public function stats(User $user)
    {
        $totalReservas = $user->reservas()->count();
        $costeTotalAcumulado = $user->reservas()->sum('coste_total');

        return response()->json([
            'user_id' => $user->id,
            'total_reservas' => $totalReservas,
            'coste_total_acumulado' => $costeTotalAcumulado,
        ], 200);
    }
}
