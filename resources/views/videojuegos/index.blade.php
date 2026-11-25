<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="font-family: 'Coda', cursive;">
            {{ __('Videojuegos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">


            @if(auth()->user()->is_admin)
            <!-- Botón Agregar -->
            <button style="display: flex; justify-content: center; align-items: center; margin-bottom:-20px;" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Añadir Videojuego
            <img src="/imagenes/iconos/agregar-icono.png" alt="" class="iconos" style=" float:right; margin-left:5px;">
            </button>
            @endif

            <!-- Modal Agregar -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir Videojuego</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">


                    <form method="POST" action="{{ url('/videojuegos')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Nombre</label>
                        <input required type="text" name="nombre" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Género VJ</label>
                        <select required name="genero" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona un genero</option>
                        @foreach($generos_vj as $a)
                        <option value=" {{$a->id_genero}} "> {{$a->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Clasificación</label>
                        <select required name="clasificacion" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona una clasificación</option>
                        @foreach($clasificaciones_vj as $b)
                        <option value=" {{$b->id_clasificacion}} "> {{$b->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Plataforma</label>
                        <select required name="plataforma" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona una plataforma</option>
                        @foreach($plataformas_vj as $c)
                        <option value=" {{$c->id_plataforma}} "> {{$c->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Desarrollador</label>
                        <select required name="desarrollador" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona un desarrollador</option>
                        @foreach($desarrolladores_vj as $d)
                        <option value=" {{$d->id_desarrollador}} "> {{$d->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Fecha de Lanzamiento</label>
                        <input required type="date" name="fecha_lanzamiento" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Idioma</label>
                        <select required name="idioma" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona un idioma</option>
                        @foreach($idiomas_vj as $e)
                        <option value=" {{$e->id_idioma}} "> {{$e->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Precio</label>
                        <input required type="number" step="0.01" name="precio" placeholder="Ingrese un precio" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Calificación</label>
                        <input required type="number" max="10" name="calificacion" placeholder="Ingrese una calificación" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Sipnosis</label>
                        <textarea required name="sipnosis" class="form-control" aria-label="With textarea"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Agregar en la lista:</label>
                        <select required name="tipo_lista" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona una lista</option>
                        @foreach($tipo_lista_vj as $f)
                        <option value=" {{$f->id_tipo_lista}} "> {{$f->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Portada</label>
                        <input required type="file" name="portada" class="form-control" id="exampleInputPassword1">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Añadir</button>
                    </form>
                </div>
                </div>
            </div>
            </div>
            <!-- Final Modal Agregar -->
            <br>

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg" style="border: 1px solid gray;">


            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" style="margin-top:20px;">
                <div class="carousel-inner">
                    @foreach($videojuegos as $key => $p)
                    <div class="carousel-item {{$key==0 ? 'active':''}}" style="width: 1000px; margin-left:107px; margin-right:107px;">
                    <img src="{{asset($p->portada)}}" class="d-block w-100" alt="{{$p->titulo}}">
                    </div>
                    @endforeach
                </div>
            </div>
            <br>

            <!-- Contenedor, Cuerpo de la pagina-->
            <div class="containerContenido">
                <!-- Contenedor Columna de Videojuegos-->
                <div class="containerVJ">
                    <h4 class="header-post">VIDEOJUEGOS</h4>
                    @foreach($videojuegos as $x)
                    <div class="card mb-3 border-secondary" >
                    <div class="row g-0">
                        <div class="col-md-4">
                        <img src="{{asset($x->portada)}}" class="img-fluid rounded-start img-thumbnail" alt="{{$x->titulo}}">
                        </div>
                        <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><a href="/videojuegos/{{$x->id_videojuego}}">{{$x->nombre}}</a></h5>
                            <p class="card-text">Sipnosis: {{$x->sipnosis}} </p>
                            <div class="containerColumnas">
                                <p class="card-text"><small class="text-muted"> Género: {{$x->genero}} <br> Clasificación: {{$x->clasificacion}} <br> Plataforma: {{$x->plataforma}} </small></p>
                                <p class="card-text" style="margin-left: 20px;"><small class="text-muted"> Desarrollador: {{$x->desarrollador}} <br> Idioma: {{$x->idioma}} <br> Precio: {{$x->precio}} </small></p>
                            </div>
                            @if($x->tipo_lista=='Próximamente')
                            <div class="card-footer"><b style="color: red !important;">{{$x->tipo_lista}}</b> / Fecha próxima de lanzamiento: {{$x->fecha_lanzamiento}}</div>
                            @elseif($x->tipo_lista=='En oferta')
                            <div class="card-footer"><b style="color: red !important;">{{$x->tipo_lista}}</b> / Lanzado en: {{$x->fecha_lanzamiento}}</div>
                            @endif
                        </div>
                        </div>
                    </div>
                    </div>
                    @endforeach
                </div>
            </div>


            <!--
                <table class="table table-striped table-primary">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nombre</th>
                    <th scope="col">Género</th>
                    <th scope="col">Clasificación</th>
                    <th scope="col">Plataforma</th>
                    <th scope="col">Desarrollador</th>
                    <th scope="col">Fecha de Lanzamiento</th>
                    <th scope="col">Idioma</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Calificación</th>
                    <th scope="col">Sipnosis</th>
                    <th scope="col">Tipo Lista</th>
                    <th>Acciones</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($videojuegos as $x)
                    <tr>
                    <th scope="row"> {{$loop->iteration}} </th>
                    <td> {{$x->nombre}} </td>
                    <td> {{$x->genero}} </td>
                    <td> {{$x->clasificacion}} </td>
                    <td> {{$x->plataforma}} </td>
                    <td> {{$x->desarrollador}} </td>
                    <td> {{$x->fecha_lanzamiento}} </td>
                    <td> {{$x->idioma}} </td>
                    <td> {{$x->precio}} </td>
                    <td> {{$x->calificacion}} </td>
                    <td> {{$x->sipnosis}} </td>
                    <td> {{$x->tipo_lista}} </td>
                    <td>


                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_videojuego}}">
                    Eliminar
                    </button>

                    <div class="modal fade" id="modalEliminar{{$x->id_videojuego}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/videojuegos/'.$x->id_videojuego)}}">
                        {{csrf_field()}}
                        {{method_field('DELETE')}}
                        <div class="mb-3">
                            ¿Desea eliminar la noticia: {{$x->nombre}}?
                            <input type="hidden" name="nombre" value="{{$x->nombre}}">
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                        </div>
                        </div>
                    </div>
                    </div>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
                -->

            </div>
        </div>
    </div>
</x-app-layout>
