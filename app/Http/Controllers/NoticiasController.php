<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Categoria;
use App\Models\Comentario_Post;
use App\Models\User;
use App\Models\Videojuego;
use Illuminate\Support\Facades\DB;

class NoticiasController extends Controller
{
    public function index(Request $request)
    {
        $tipo_post = 1;
        $noticias=Post::where('tipo_post', $tipo_post)
        ->join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->join('tipo_posts', 'tipo_post', 'tipo_posts.id_tipo_post')
        ->orderBy('posts.fecha_hora', 'DESC')
        ->paginate(10, array('posts.id_post','users.name as autor', 'posts.fecha_hora',
        'categorias.nombre as categoria', 'posts.titulo', 'posts.subtitulo', 'posts.entradilla',
        'posts.cuerpo', 'tipo_posts.nombre as tipo_post', 'posts.portada'));
        
        $videojuegos=Videojuego::join('tipo__lista__vjs', 'tipo_lista', 'tipo__lista__vjs.id_tipo_lista')
        ->join('genero__vjs', 'genero', 'genero__vjs.id_genero')
        ->join('clasificacion__vjs', 'clasificacion', 'clasificacion__vjs.id_clasificacion')
        ->orderBy('videojuegos.id_videojuego', 'DESC')
        ->join('plataforma__vjs', 'plataforma', 'id_plataforma')
        ->paginate(5, array('tipo__lista__vjs.nombre as tipo_lista', 'videojuegos.id_videojuego',
        'videojuegos.nombre', 'videojuegos.sipnosis', 'plataforma__vjs.nombre as plataforma',
        'videojuegos.precio', 'videojuegos.calificacion', 'clasificacion__vjs.nombre as clasificacion',
        'genero__vjs.nombre as genero', 'videojuegos.portada'));
        
        $categorias=Categoria::paginate(10);
        
        $trueAutor=1;
        $autores=User::where('is_autor', $trueAutor)->paginate(10);

        return view ('noticias.index', compact('noticias', 'categorias', 'autores', 'videojuegos'));
    }

    public function store(Request $request)
    {
        //$datosNoticia = request()->except('_token');
        //Post::insert($datosNoticia);
        //return redirect('/noticias');
        if($request->condicion=='comentario') {
            $comentarioIngresar = New Comentario_Post();
            $comentarioIngresar->usuario = $request->usuario;
            $comentarioIngresar->fecha_hora = $request->fecha_hora = date('Y-m-d H:i:s');
            $comentarioIngresar->mensaje = $request->mensaje;
            $comentarioIngresar->post = $request->post;
            $comentarioIngresar->save();

            return redirect('/noticias/'.$request->post);
        }

        if($request->condicion=='noticia') {
            $noticiaIngresar = new Post();
            if($request->hasFile('portada')) {
                $img = $request->file('portada');
                $rutaImagen = 'imagenes/noticias/';
                $nombreImagen = time() . '-' . $img->getClientOriginalName();
                $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
                $noticiaIngresar->portada = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
            }

            $noticiaIngresar->autor = $request->autor;
            $noticiaIngresar->fecha_hora = $request->fecha_hora;
            $noticiaIngresar->categoria = $request->categoria;
            $noticiaIngresar->titulo = $request->titulo;
            $noticiaIngresar->subtitulo = $request->subtitulo;
            $noticiaIngresar->entradilla = $request->entradilla;
            $noticiaIngresar->cuerpo = $request->cuerpo;
            $noticiaIngresar->tipo_post = $request->tipo_post;
            $noticiaIngresar->save();

            return redirect('/noticias');
        }
    }

    public function destroy(Request $request, $id_post)
    {
        try{
            //Post::destroy($id); Este se utiliza cuando la llave primaria sea 'id'
            Post::where('id_post', $id_post)->delete();
            return redirect ('/noticias');
        }catch(\Exception $exception){
            return redirect('/noticias');
        }
    }

    public function show(Request $request, $id_post)
    {
        $tipo_post = 1;
        $noticia=Post::where('tipo_post', $tipo_post)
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
        ->where('post', $id_post)->orderBy('comentario__posts.fecha_hora', 'DESC')
        ->paginate(10, array('users.name as usuario', 'comentario__posts.mensaje',
        'comentario__posts.fecha_hora', 'comentario__posts.post'));

        return view ('noticias.show', compact('noticia', 'categorias', 'autores', 'comentarios'));
    }

    public function update(Request $request)
    {
        //$datosNoticia=request()->except('_token', '_method');
        //DB::table('posts')->where('id_post', $datosNoticia['id_post'])->update([ 'autor' => $datosNoticia['autor'],'fecha_hora' => $datosNoticia['fecha_hora'], 'categoria' => $datosNoticia['categoria'], 'titulo' => $datosNoticia['titulo'], 'subtitulo' => $datosNoticia['subtitulo'], 'entradilla' => $datosNoticia['entradilla'], 'cuerpo' => $datosNoticia['cuerpo']]);
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/noticias/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $imagenIngresar = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        DB::table('posts')->where('id_post', $request->id_post)
        ->update([ 'autor' => $request->autor,'fecha_hora' => $request->fecha_hora,
        'categoria' => $request->categoria, 'titulo' => $request->titulo,
        'subtitulo' => $request->subtitulo, 'entradilla' => $request->entradilla,
        'cuerpo' => $request->cuerpo, 'portada' => $imagenIngresar]);

        return redirect('/noticias/'.$request->id_post);
    }
}
