<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Image;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function  pagRegistro()
    {
        //dd('pagina 03');
        return view('registro');
    }

    public function create(Request $request){
        //dd($request );

        $request->validate([
            'name' => 'required|string|max:25',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:3|confirmed',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Validación para la imagen
        ]);

$user = User::create([
        'name' => $request->name,
        'email' => $request->email,
         'rol' => 'usiuario',
        'password' => bcrypt($request->password),
        //'img' => isset($nombreimg) ? $nombreimg : null, // Guarda el nombre de la imagen o null si no se subió ninguna
    
    
    ]);


        $rutacarpeta = public_path("images/imgusers");
        if($request->hasFile('img')){
            if(!file_exists($rutacarpeta)){
                mkdir($rutacarpeta,0777,true);
            }
            $foto = $request->file('img');
            $nombreimg =time()."_".$foto->getClientOriginalName(); // no admite duplicados 
            $foto->move($rutacarpeta,$nombreimg); // guarda la imagen en la carpeta

            
            $rutalogica = "images/imgusers/";
        $userfoto = Image::create([
        'ruta'=> $rutalogica. $nombreimg,
        'user_id' => $user->id, // guarda el id del usuario junto con la imagen
    ]);


    }


    
   
    //return redirect()->route('regristro')->with('success', 'Usuario registrado exitosamente.'); // alreta de exito

    return redirect()->route('index')->with('creado','creado'); // alerta de exito
}


public function validar(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:3',
    ]);

    if(auth()->attempt($request->only('email','password'))){
        $persona = auth()->user();

        // Buscar la imagen asociada al usuario
        $imagen = \App\Models\Image::where('user_id', $persona->id)->first();

        // Si existe imagen, pasar la ruta, si no, null o una imagen por defecto
        $rutaImagen = $imagen ? $imagen->ruta : 'images/imgusers/default.png';

        // Puedes pasar la ruta y el usuario a la vista
        return view('inicio', [
            'persona' => $persona,
            'rutaImagen' => $rutaImagen
        ]);
    }

    // Si la autenticación falla, redirige de vuelta con un mensaje de error
    return back()->withErrors([
        'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
    ])->onlyInput('email');
}






}