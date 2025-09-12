<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;


class ClienteController extends Controller
{
    public function index(){
        $opc = "";
        $valor = "";
        $users = DB::table('users')
        ->paginate(10);
        return view('admin.perfil',compact('users'))->with(['opc'=>$opc,'valor'=>$valor ]);
    }
    public function crear()
    {
        $user = new User();
        return view('admin.formularioCliente', compact('user'));
    }
    public function editar($id)
    {
        $user = User::find($id);
        $is_admin = $user->is_admin;

        return view('admin.formularioCliente')
            ->with(['user' => $user]);
    }

    public function registrar(Request $request)     
    {
        $user = new User();

        $name = $request->name; 
        $email = $request->email;
        $password = $request->password;
        $is_admin = $request->is_admin;

        if(isset($request->user_id))
        {
            $id=$request->user_id;
            $user = User::find($id);
        }

        $user->name = $name;
        $user->email = $email;
        $user->password = $password;
        $user->is_admin=$is_admin;
        $user->save();


        return redirect()->route('cliente.index');
    }

    public function eliminar(Request $request)
    {
        try
        {
            $idUser = $request->user_id;
            User::find($idUser)->delete();
        }
        catch (\Exception $exception)
        {
            return redirect()->route('Cliente_index')
            ->withErrors(['message' => 'Usuario asociado al carrito']);
        }

        return redirect()->route('cliente.index');
    }

    public function filtrar(Request $request)
    {
        $opc = $request->opc;
        $valor = $request->valor;
        switch ($opc) {
            case 'nombre':
                $operador = 'like';
                $valor = '%' . $valor . '%';     
                break;
            case 'email':
                $operador = 'like';
                $valor = '%' . $valor . '%';    
                break;
            default:
            $operador = '=';
                break;
        }
        
        $users = DB::table('users')
            ->where($opc,$operador,$valor)
            ->paginate(10);
        return view('admin.perfil',compact('users'))->with(['opc'=>$opc,'valor'=>$valor]);

    }


}