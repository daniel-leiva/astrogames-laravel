<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Categoria;
use App\Models\Review;
use App\Models\User;
use App\Models\Comentario_Post;
use App\Models\Videojuego;
use Illuminate\Support\Facades\DB;

class GuiasController extends Controller
{
    public function index(Request $request)
    {
        $tipo_post = 2;
        $guias=Post::where('tipo_post', $tipo_post)
        ->join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->join('tipo_posts', 'tipo_post', 'tipo_posts.id_tipo_post')
        ->orderBy('posts.fecha_hora', 'DESC')
        ->paginate(10, array('posts.id_post','users.name as autor', 'posts.fecha_hora',
        'categorias.nombre as categoria', 'posts.titulo', 'posts.subtitulo',
        'posts.entradilla', 'posts.cuerpo', 'tipo_posts.nombre as tipo_post', 'posts.portada'));

        $reviews=Review::join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria','categorias.id_categoria')
        ->orderBy('reviews.fecha_hora', 'DESC')
        ->paginate(10, array('reviews.id_review','users.name as autor', 'reviews.fecha_hora',
        'categorias.nombre as categoria', 'reviews.titulo', 'reviews.subtitulo',
        'reviews.entradilla', 'reviews.cuerpo', 'reviews.conclusion', 'reviews.calificacion',
        'reviews.portada'));

        $categorias=Categoria::paginate(10);

        $trueAutor=1;
        $autores=User::where('is_autor', $trueAutor)->paginate(10);

        return view('guias.index', compact('guias', 'categorias', 'autores', 'reviews'));
    }

    public function store(Request $request)
    {
        //$datosGuia = request()->except('_token');
        //Post::insert($datosGuia);
        if($request->condicion=='comentario') {
            $comentarioIngresar = New Comentario_Post();
            $comentarioIngresar->usuario = $request->usuario;
            $comentarioIngresar->fecha_hora = $request->fecha_hora = date('Y-m-d H:i:s');
            $comentarioIngresar->mensaje = $request->mensaje;
            $comentarioIngresar->post = $request->post;
            $comentarioIngresar->save();

            return redirect('/guias/'.$request->post);
        }

        if($request->condicion=='guia') {
            $guiaIngresar = new Post();
            if($request->hasFile('portada')){
                $img = $request->file('portada');
                $rutaImagen = 'imagenes/guias/';
                $nombreImagen = time() . '-' . $img->getClientOriginalName();
                $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
                $guiaIngresar->portada = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
            }

            $guiaIngresar->autor = $request->autor;
            $guiaIngresar->fecha_hora = $request->fecha_hora;
            $guiaIngresar->categoria = $request->categoria;
            $guiaIngresar->titulo = $request->titulo;
            $guiaIngresar->subtitulo = $request->subtitulo;
            $guiaIngresar->entradilla = $request->entradilla;
            $guiaIngresar->cuerpo = $request->cuerpo;
            $guiaIngresar->tipo_post = $request->tipo_post;
            $guiaIngresar->save();

            return redirect('/guias');
        }
    }

    public function destroy(Request $request, $id_post)
    {
        try{
            //Post::destroy($id); Este se utiliza cuando la llave primaria sea 'id'
            Post::where('id_post', $id_post)->delete();
            return redirect ('/guias');
        }catch(\Exception $exception){
            return redirect('/guias');
        }
    }

    public function show(Request $request, $id_post)
    {
        $tipo_post = 2;
        $guia=Post::where('tipo_post', $tipo_post)
        ->where('posts.id_post', $id_post)
        ->join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->join('tipo_posts', 'tipo_post', 'tipo_posts.id_tipo_post')
        ->orderBy('posts.fecha_hora', 'DESC')
        ->paginate(1, array('posts.id_post','users.name as autor', 'posts.fecha_hora',
        'categorias.nombre as categoria', 'posts.titulo', 'posts.subtitulo', 'posts.entradilla',
        'posts.cuerpo', 'tipo_posts.nombre as tipo_post'));

        $categorias=Categoria::paginate(10);

        $trueAutor=1;
        $autores=User::where('is_autor', $trueAutor)->paginate(10);

        $comentarios=Comentario_Post::join('users', 'usuario', 'users.id')
        ->where('post', $id_post)
        ->orderBy('comentario__posts.fecha_hora', 'DESC')
        ->paginate(10, array('users.name as usuario', 'comentario__posts.mensaje',
        'comentario__posts.fecha_hora', 'comentario__posts.post'));

        return view ('guias.show', compact('guia', 'categorias', 'autores', 'comentarios'));
    }

    public function update(Request $request)
    {
        //$datosGuia=request()->except('_token', '_method');
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/guias/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $imagenIngresar = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        DB::table('posts')
        ->where('id_post', $request->id_post)
        ->update([ 'autor' => $request->autor,'fecha_hora' => $request->fecha_hora,
        'categoria' => $request->categoria, 'titulo' => $request->titulo,
        'subtitulo' => $request->subtitulo, 'entradilla' => $request->entradilla,
        'cuerpo' => $request->cuerpo, 'portada' => $imagenIngresar]);

        return redirect('/guias/'.$request->id_post);
    }
}
