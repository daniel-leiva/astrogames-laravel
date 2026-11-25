<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\Categoria;
use App\Models\Post;
use COM;
use Illuminate\Support\Facades\DB;

class EventosController extends Controller
{
    public function index(Request $request)
    {
        $eventos=Evento::join('categorias', 'categoria', 'categorias.id_categoria')
        ->orderBy('eventos.fecha_hora', 'DESC')
        ->paginate(10, array('eventos.id_evento','categorias.nombre as categoria',
        'eventos.titulo', 'eventos.subtitulo', 'eventos.fecha_hora', 'eventos.descripcion',
        'eventos.direccion', 'eventos.nota', 'eventos.portada'));

        $tipo_post = 1;
        $noticias=Post::where('tipo_post', $tipo_post)
        ->join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->join('tipo_posts', 'tipo_post', 'tipo_posts.id_tipo_post')
        ->orderBy('posts.fecha_hora', 'DESC')
        ->paginate(10, array('posts.id_post','users.name as autor', 'posts.fecha_hora',
        'categorias.nombre as categoria', 'posts.titulo', 'posts.subtitulo', 'posts.entradilla',
        'posts.cuerpo', 'tipo_posts.nombre as tipo_post', 'posts.portada'));

        $categorias=Categoria::paginate(10);

        return view('eventos.index', compact('eventos', 'categorias', 'noticias'));
    }

    public function store(Request $request)
    {
        //$datosEvento = request()->except('_token');
        //Evento::insert($datosEvento);
        $eventoIngresar = new Evento();
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/eventos/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $eventoIngresar->portada = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        $eventoIngresar->categoria = $request->categoria;
        $eventoIngresar->titulo = $request->titulo;
        $eventoIngresar->subtitulo = $request->subtitulo;
        $eventoIngresar->fecha_hora = $request->fecha_hora;
        $eventoIngresar->descripcion = $request->descripcion;
        $eventoIngresar->direccion = $request->direccion;
        $eventoIngresar->nota = $request->nota;
        $eventoIngresar->save();

        return redirect('/eventos');
    }

    public function destroy(Request $request, $id_evento)
    {
        try{
            //Post::destroy($id); Este se utiliza cuando la llave primaria sea 'id'
            Evento::where('id_evento', $id_evento)->delete();
            return redirect ('/eventos');
        }catch(\Exception $exception){
            return redirect('/eventos');
        }
    }

    public function show(Request $request, $id_evento)
    {
        $evento=Evento::join('categorias', 'categoria', 'categorias.id_categoria')
        ->orderBy('eventos.fecha_hora', 'DESC')
        ->where('id_evento', $id_evento)
        ->paginate(1, array('eventos.id_evento','categorias.nombre as categoria',
        'eventos.titulo', 'eventos.subtitulo', 'eventos.fecha_hora', 'eventos.descripcion',
        'eventos.direccion', 'eventos.nota'));
        $categorias=Categoria::paginate(10);

        return view('eventos.show', compact('evento', 'categorias'));
    }

    public function update(Request $request)
    {
        //$datosEvento=request()->except('_token', '_method');
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/eventos/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $imagenIngresar = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        DB::table('eventos')
        ->where('id_evento', $request->id_evento)
        ->update(['categoria' => $request->categoria, 'titulo' => $request->titulo,
        'subtitulo' => $request->subtitulo, 'fecha_hora' => $request->fecha_hora,
        'descripcion' => $request->descripcion, 'direccion' => $request->direccion,
        'nota' => $request->nota, 'portada' => $imagenIngresar]);

        return redirect('/eventos/'.$request->id_evento);
    }
}
