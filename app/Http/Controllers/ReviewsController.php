<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Post;
use App\Models\Comentario_Review;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class ReviewsController extends Controller
{
    public function index(Request $request)
    {
        $reviews=Review::join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->orderBy('reviews.fecha_hora', 'DESC')
        ->paginate(10, array('reviews.id_review','users.name as autor', 'reviews.fecha_hora',
        'categorias.nombre as categoria', 'reviews.titulo', 'reviews.subtitulo',
        'reviews.entradilla', 'reviews.cuerpo', 'reviews.conclusion', 'reviews.calificacion', 'reviews.portada'));

        $tipo_post = 2;
        $guias=Post::where('tipo_post', $tipo_post)
        ->join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->join('tipo_posts', 'tipo_post', 'tipo_posts.id_tipo_post')
        ->orderBy('posts.fecha_hora', 'DESC')
        ->paginate(10, array('posts.id_post','users.name as autor', 'posts.fecha_hora',
        'categorias.nombre as categoria', 'posts.titulo', 'posts.subtitulo', 'posts.entradilla',
        'posts.cuerpo', 'tipo_posts.nombre as tipo_post', 'posts.portada'));

        $trueAutor=1;
        $autores=User::where('is_autor', $trueAutor)->paginate(10);

        $categorias=Categoria::paginate(10);

        return view('reviews.index', compact('reviews', 'autores', 'categorias', 'guias'));
    }

    public function store(Request $request)
    {
        //$datosReview = request()->except('_token');
        //Review::insert($datosReview);
        if($request->condicion=='comentario') {
            $comentarioIngresar = New Comentario_Review();
            $comentarioIngresar->usuario = $request->usuario;
            $comentarioIngresar->fecha_hora = $request->fecha_hora = date('Y-m-d H:i:s');
            $comentarioIngresar->mensaje = $request->mensaje;
            $comentarioIngresar->review = $request->review;
            $comentarioIngresar->save();

            return redirect('/reviews/'.$request->review);
        }

        if($request->condicion=='review') {
            $reviewIngresar = new Review();
            if($request->hasFile('portada')) {
                $img = $request->file('portada');
                $rutaImagen = 'imagenes/reviews/';
                $nombreImagen = time() . '-' . $img->getClientOriginalName();
                $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
                $reviewIngresar->portada = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
            }

            $reviewIngresar->autor = $request->autor;
            $reviewIngresar->fecha_hora = $request->fecha_hora;
            $reviewIngresar->categoria = $request->categoria;
            $reviewIngresar->titulo = $request->titulo;
            $reviewIngresar->subtitulo = $request->subtitulo;
            $reviewIngresar->entradilla = $request->entradilla;
            $reviewIngresar->cuerpo = $request->cuerpo;
            $reviewIngresar->conclusion = $request->conclusion;
            $reviewIngresar->calificacion = $request->calificacion;
            $reviewIngresar->save();

            return redirect('/reviews');
        }
    }

    public function destroy(Request $request, $id_review)
    {
        try{
            //Post::destroy($id); Este se utiliza cuando la llave primaria sea 'id'
            Review::where('id_review', $id_review)->delete();
            return redirect ('/reviews');
        }catch(\Exception $exception){
            return redirect('/reviews');
        }
    }

    public function show(Request $request, $id_review)
    {
        $review=Review::join('users', 'autor', 'users.id')
        ->join('categorias', 'categoria', 'categorias.id_categoria')
        ->orderBy('reviews.fecha_hora', 'DESC')
        ->where('id_review', $id_review)
        ->paginate(1, array('reviews.id_review','users.name as autor', 'reviews.fecha_hora',
        'categorias.nombre as categoria', 'reviews.titulo', 'reviews.subtitulo',
        'reviews.entradilla', 'reviews.cuerpo', 'reviews.conclusion', 'reviews.calificacion'));

        $trueAutor=1;
        $autores=User::where('is_autor', $trueAutor)->paginate(10);

        $categorias=Categoria::paginate(10);

        $comentarios=Comentario_Review::join('users', 'usuario', 'users.id')
        ->where('review', $id_review)->orderBy('comentario__reviews.fecha_hora', 'DESC')
        ->paginate(10, array('users.name as usuario', 'comentario__reviews.mensaje',
        'comentario__reviews.fecha_hora', 'comentario__reviews.review'));

        return view ('reviews.show', compact('review', 'categorias', 'autores', 'comentarios'));
    }

    public function update(Request $request)
    {
        //$datosReview=request()->except('_token', '_method');
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/reviews/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $imagenIngresar = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        DB::table('reviews')
        ->where('id_review', $request->id_review)
        ->update([ 'autor' => $request->autor,'fecha_hora' => $request->fecha_hora,
        'categoria' => $request->categoria, 'titulo' => $request->titulo,
        'subtitulo' => $request->subtitulo, 'entradilla' => $request->entradilla,
        'cuerpo' => $request->cuerpo, 'conclusion' => $request->conclusion,
        'calificacion' => $request->calificacion, 'portada' => $imagenIngresar]);

        return redirect('/reviews/'.$request->id_review);
    }
}
