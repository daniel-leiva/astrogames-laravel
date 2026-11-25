<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Videojuego;
use App\Models\Genero_Vj;
use App\Models\Clasificacion_Vj;
use App\Models\Plataforma_vj;
use App\Models\Desarrollador_Vj;
use App\Models\Idioma_vj;
use App\Models\Tipo_Lista_Vj;
use Illuminate\Support\Facades\DB;

class VideojuegosController extends Controller
{
    public function index(Request $request)
    {
        $videojuegos=Videojuego::join('genero__vjs', 'genero', 'genero__vjs.id_genero')
        ->join('clasificacion__vjs', 'clasificacion', 'clasificacion__vjs.id_clasificacion')
        ->join('plataforma__vjs', 'plataforma', 'plataforma__vjs.id_plataforma')
        ->join('desarrollador__vjs', 'desarrollador', 'desarrollador__vjs.id_desarrollador')
        ->join('idioma__vjs', 'idioma', 'idioma__vjs.id_idioma')
        ->join('tipo__lista__vjs', 'tipo_lista', 'tipo__lista__vjs.id_tipo_lista')
        ->orderBy('videojuegos.id_videojuego', 'DESC')
        ->paginate(10, array('videojuegos.id_videojuego','videojuegos.nombre', 'genero__vjs.nombre as genero',
        'clasificacion__vjs.nombre as clasificacion', 'plataforma__vjs.nombre as plataforma',
        'desarrollador__vjs.nombre as desarrollador', 'videojuegos.fecha_lanzamiento',
        'idioma__vjs.nombre as idioma', 'videojuegos.precio', 'videojuegos.calificacion',
        'videojuegos.sipnosis', 'tipo__lista__vjs.nombre as tipo_lista', 'videojuegos.portada'));

        $generos_vj=Genero_Vj::paginate(10);

        $clasificaciones_vj=Clasificacion_Vj::paginate(10);

        $plataformas_vj=Plataforma_vj::paginate(10);

        $desarrolladores_vj=Desarrollador_Vj::paginate(10);

        $idiomas_vj=Idioma_vj::paginate(10);

        $tipo_lista_vj=Tipo_Lista_Vj::paginate(10);

        return view('videojuegos.index', compact('videojuegos', 'generos_vj', 'clasificaciones_vj',
        'plataformas_vj', 'desarrolladores_vj', 'idiomas_vj', 'tipo_lista_vj'));
    }

    public function store(Request $request)
    {
        //$datosVideojuego = request()->except('_token');
        //Videojuego::insert($datosVideojuego);
        $videojuegoIngresar = new Videojuego();
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/videojuegos/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $videojuegoIngresar->portada = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        $videojuegoIngresar->nombre = $request->nombre;
        $videojuegoIngresar->genero = $request->genero;
        $videojuegoIngresar->clasificacion = $request->clasificacion;
        $videojuegoIngresar->plataforma = $request->plataforma;
        $videojuegoIngresar->desarrollador = $request->desarrollador;
        $videojuegoIngresar->fecha_lanzamiento = $request->fecha_lanzamiento;
        $videojuegoIngresar->idioma = $request->idioma;
        $videojuegoIngresar->precio = $request->precio;
        $videojuegoIngresar->calificacion = $request->calificacion;
        $videojuegoIngresar->sipnosis = $request->sipnosis;
        $videojuegoIngresar->tipo_lista = $request->tipo_lista;
        $videojuegoIngresar->save();

        return redirect('/videojuegos');
    }

    public function destroy(Request $request, $id_videojuego)
    {
        try{
            //Post::destroy($id); Este se utiliza cuando la llave primaria sea 'id'
            Videojuego::where('id_videojuego', $id_videojuego)->delete();
            return redirect ('/videojuegos');
        }catch(\Exception $exception){
            return redirect('/videojuegos');
        }
    }

    public function show(Request $request, $id_videojuego)
    {
        $videojuego=Videojuego::join('genero__vjs', 'genero', 'genero__vjs.id_genero')
        ->join('clasificacion__vjs', 'clasificacion', 'clasificacion__vjs.id_clasificacion')
        ->join('plataforma__vjs', 'plataforma', 'plataforma__vjs.id_plataforma')
        ->join('desarrollador__vjs', 'desarrollador', 'desarrollador__vjs.id_desarrollador')
        ->join('idioma__vjs', 'idioma', 'idioma__vjs.id_idioma')
        ->join('tipo__lista__vjs', 'tipo_lista', 'tipo__lista__vjs.id_tipo_lista')
        ->where('id_videojuego', $id_videojuego)
        ->paginate(1, array('videojuegos.id_videojuego','videojuegos.nombre', 'genero__vjs.nombre as genero',
        'clasificacion__vjs.nombre as clasificacion', 'plataforma__vjs.nombre as plataforma',
        'desarrollador__vjs.nombre as desarrollador', 'videojuegos.fecha_lanzamiento',
        'idioma__vjs.nombre as idioma', 'videojuegos.precio', 'videojuegos.calificacion',
        'videojuegos.sipnosis', 'tipo__lista__vjs.nombre as tipo_lista'));

        $generos_vj=Genero_Vj::paginate(10);

        $clasificaciones_vj=Clasificacion_Vj::paginate(10);

        $plataformas_vj=Plataforma_vj::paginate(10);

        $desarrolladores_vj=Desarrollador_Vj::paginate(10);

        $idiomas_vj=Idioma_vj::paginate(10);

        $tipo_lista_vj=Tipo_Lista_Vj::paginate(10);

        return view('videojuegos.show', compact('videojuego', 'generos_vj', 'clasificaciones_vj',
        'plataformas_vj', 'desarrolladores_vj', 'idiomas_vj', 'tipo_lista_vj'));
    }

    public function update(Request $request)
    {
        //$datosVideojuego=request()->except('_token', '_method');
        if($request->hasFile('portada')) {
            $img = $request->file('portada');
            $rutaImagen = 'imagenes/videojuegos/';
            $nombreImagen = time() . '-' . $img->getClientOriginalName();
            $subirImagen = $request->file('portada')->move($rutaImagen, $nombreImagen);//Copia la imagen en la carpeta /imagenes/noticias/
            $imagenIngresar = $rutaImagen . $nombreImagen;//Guarda la ruta en la base de datos
        }

        DB::table('videojuegos')
        ->where('id_videojuego', $request->id_videojuego)
        ->update([ 'nombre' => $request->nombre,'genero' => $request->genero,
        'clasificacion' => $request->clasificacion, 'plataforma' => $request->plataforma,
        'desarrollador' => $request->desarrollador, 'fecha_lanzamiento' => $request->fecha_lanzamiento,
        'idioma' => $request->idioma, 'precio' => $request->precio, 'calificacion' => $request->calificacion,
        'sipnosis' => $request->sipnosis, 'portada' => $imagenIngresar]);

        return redirect('/videojuegos/'.$request->id_videojuego);
    }
}
