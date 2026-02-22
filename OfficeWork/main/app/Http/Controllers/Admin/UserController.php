<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\UserService;
use App\Models\Admin\BusinessBranch;
use App\Models\Admin\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\Fluent\Concerns\Has;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = UserService::build()->getCurrentBusinessBranchUsers();
        return view('dashboard.pages.users.all')->with(['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('dashboard.pages.users.add');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns|indisposable|unique:users,email',
            'phone' => 'required|unique:users,phone',
        ]);

        $user = UserService::build()->store($request->merge(['password' => Hash::make('Pa$$w0rd!'), 'pin' => '2213']));
        $user->business_branch_users()->attach(session()->get('business_branch')->id);
        $user->assignRole([$request->role]);
        return redirect()->route('settings.users.index');
    }

    /**
     * @param User $user
     * @return View
     */
    public function edit(Request $request, User $user):\Illuminate\Contracts\View\View
    {
        return view('dashboard.pages.users.add')->with(['user' => $user, 'redirect' => $request->redirect]);
    }

    /**
     * @param Request $request
     * @param User $user
     * @return RedirectResponse
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns|indisposable|unique:users,email,'.$user->id,
            'phone' => 'required|unique:users,phone,'.$user->id,
        ]);
        $user = UserService::build()->store($request);
        $user->assignRole([$request->role]);
        $redirect_route = !is_null($request->redirect) ?  'settings.profile' : 'settings.users.index';
        return redirect()->route($redirect_route);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('settings.users.index');
    }

    public function qrDownload(){
        $path = storage_path('app/public/qrcode.png');
        QrCode::encoding('UTF-8')->size(200)->margin(2)->backgroundColor(255,255,255)
            ->format('png')
            ->generate(Auth::user()->id.' | '.Auth::user()->email.' | '.Auth::user()->password, $path);

        // Download file with custom headers
        return response()->download($path);
    }

    public function changePin(Request $request){
        $user = Auth::user();
        $request->validate([
            'old_pin' => 'required',
            'new_pin' => 'required',
        ]);
        if ($user->pin != $request->old_pin){
            return redirect()->back()->withInput()->withErrors(['old_pin' => 'Old Pin Code does not match.']);
        }
        DB::transaction(function () use($user, $request){
            $user->pin = $request->new_pin;
            $user->save();
        });
        return redirect()->back()->with(['success' => 'Pin Code changed Successfully.']);
    }
}
