<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(LoginRequest $request)
    {
        try {
            $model = User::with('role:id,name,slug')->where(function ($query) use ($request) {
                $query->where('email', $request->input('email'));
            })->first();

            if ($model && Hash::check($request->input('password'), $model->password)) {

                $token = JWTAuth::fromUser($model);

                $loginData = [
                    'id' => $model->id,
                    'name' => $model->name,
                    'email' => $model->email,
                    'type' => 'Bearer',
                    'token' => $token,
                    'photo_profile' => $model->photo_profile ?? null,
                    'photo_ktp' => $model->photo_ktp ?? null,
                    'role' => $model->role
                ];

                $success = api_format(true, ["email" => 'Berhasil masuk'], $loginData, []);
                return response()->json($success, 200);
            }

            $errorlogin = [
                "email" => 'Kredensial ini tidak cocok dengan catatan kami.'
            ];

            $success = api_format(false, $errorlogin, $this->loginData(), []);
            return response()->json($success, 401);
        } catch (\Exception $ex) {
            $success = api_format(false, ["message" => $ex->getMessage()], $this->loginData(), []);
            return response()->json($success, 500);
        }
    }

    private function loginData()
    {
        return [
            'id' => 0,
            'name' => '',
            'email' => '',
            'type' => '',
            'token' => '',
            'photo' => '',
            'role' => null
        ];
    }
}
