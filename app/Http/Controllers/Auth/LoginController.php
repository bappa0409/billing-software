<?php

namespace App\Http\Controllers\Auth;

use App\Auth\OracleUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Services\OracleProcedureService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    protected $oracle;

    public function __construct(OracleProcedureService $oracle)
    {
        $this->oracle = $oracle;
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $bindings = [
            'p_USER_NAME' => strtoupper($request->username),
            'p_USER_PASSWORD' => $request->password,
        ];
        

        $userData = $this->oracle->fetchProcedure('EMP.PKG_SELECT_USER', 'USER_LOGIN', $bindings);

        if ($userData && isset($userData[0]['USER_PASSWORD'])) {
            if ($request->password === $userData[0]['USER_PASSWORD']) {

                $oracleUser = new OracleUser($userData[0]);

                Auth::login($oracleUser);

                // Store user data for custom user provider
                session(['user_data' => $userData[0]]);

                // Store custom session variables
                session([
                    'USER_ID' => $userData[0]['USER_ID'] ?? '',
                    'USER_NAME' => $userData[0]['USER_NAME'] ?? '',
                ]);

                $request->session()->regenerate();

                return redirect()->intended('/dashboard');
            }
        }

        throw ValidationException::withMessages([
            'username' => ['Invalid credentials.'],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
