<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        @foreach($videojuego as $x)
        {{$x->nombre}}
        @endforeach
        </h2>
    </x-slot>

    <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
            
            <!-- Tabla Videojuego (plantilla show) -->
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
                    <!-- Condición columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <th>Acciones</th>
                    @endif

                    </tr>
                </thead>
                <tbody>
                    @foreach($videojuego as $x)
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
                    <!-- Condición columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <td>
                    

                    <!-- Botón Eliminar -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_videojuego}}">
                    <img src="/imagenes/iconos/eliminar-icono.png" alt="Eliminar" class="iconos">
                    </button>

                    <!-- Modal Eliminar -->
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
                    <!-- Final Modal Eliminar -->


                    <!-- Botón Modificar -->
                    <button style="margin-top: 5px;" type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalModificar{{$x->id_videojuego}}">
                    <img src="/imagenes/iconos/editar-icono.png" alt="Modificar" class="iconos">
                    </button>

                    <!-- Modal Modificar -->
                    <div class="modal fade" id="modalModificar{{$x->id_videojuego}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modificar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/videojuegos/'.$x->id_videojuego)}}" enctype="multipart/form-data">
                        {{csrf_field()}}
                        {{method_field('PUT')}}
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">ID Videojuego</label>
                            <input readonly type="number" name="id_videojuego" value="{{$x->id_videojuego}}" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Nombre</label>
                            <input required type="text" name="nombre" value="{{$x->nombre}}" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Género VJ</label>
                            <select required name="genero" value="{{$x->genero}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona un genero</option>
                            @foreach($generos_vj as $a)
                            <option value=" {{$a->id_genero}} "> {{$a->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Clasificación</label>
                            <select required name="clasificacion" value="{{$x->clasificacion}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona una clasificación</option>
                            @foreach($clasificaciones_vj as $b)
                            <option value=" {{$b->id_clasificacion}} "> {{$b->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Plataforma</label>
                            <select required name="plataforma" value="{{$x->plataforma}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona una plataforma</option>
                            @foreach($plataformas_vj as $c)
                            <option value=" {{$c->id_plataforma}} "> {{$c->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Desarrollador</label>
                            <select required name="desarrollador" value="{{$x->desarrollador}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona un desarrollador</option>
                            @foreach($desarrolladores_vj as $d)
                            <option value=" {{$d->id_desarrollador}} "> {{$d->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Fecha de Lanzamiento</label>
                            <input required type="date" name="fecha_lanzamiento" value="{{$x->fecha_lanzamiento}}" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Idioma</label>
                            <select required name="idioma" value="{{$x->idioma}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona un idioma</option>
                            @foreach($idiomas_vj as $e)
                            <option value=" {{$e->id_idioma}} "> {{$e->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Precio</label>
                            <input required type="number" step="0.01" name="precio" value="{{$x->precio}}" placeholder="Ingrese un precio" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Calificación</label>
                            <input required type="number" max="10" name="calificacion" value="{{$x->calificacion}}" placeholder="Ingrese una calificación" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Sipnosis</label>
                            <textarea required name="sipnosis" value="{{$x->sipnosis}}" class="form-control" aria-label="With textarea"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Agregar en la lista:</label>
                            <select required name="tipo_lista" value="{{$x->tipo_lista}}" class="form-select" aria-label="Default select example">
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
                            <button type="submit" class="btn btn-warning">Modificar</button>
                        </form>
                        </div>
                        </div>
                    </div>
                    </div>
                    <!-- Final Modal Modificar -->
                    </td>
                    @endif
                    <!-- Condición columna Acciones (user admin) -->

                    </tr>
                    @endforeach
                </tbody>
                </table>
                <!-- Fin Tabla Videojuego -->
                
        </div>
    </div>
</x-app-layout>
