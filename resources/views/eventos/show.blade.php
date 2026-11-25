<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        @foreach($evento as $x)
        {{$x->titulo}}
        @endforeach
        </h2>
    </x-slot>

    <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
        
        <!-- Tabla Evento (plantilla show) -->
        <table class="table table-striped table-primary">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Título</th>
                    <th scope="col">Subtítulo</th>
                    <th scope="col">Descripción</th>
                    <th scope="col">Dirección</th>
                    <th scope="col">Nota</th>
                    <!-- Condición columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <th>Acciones</th>
                    @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($evento as $x)
                    <tr>
                    <th scope="row"> {{$loop->iteration}} </th>
                    <td> {{$x->categoria}} </td>
                    <td> {{$x->fecha_hora}} </td>
                    <td> {{$x->titulo}} </td>
                    <td> {{$x->subtitulo}} </td>
                    <td> {{$x->descripcion}} </td>
                    <td> {{$x->direccion}} </td>
                    <td> {{$x->nota}} </td>
                    <!-- Condición columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <td>

                    <!-- Botón Eliminar -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_evento}}">
                    <img src="/imagenes/iconos/eliminar-icono.png" alt="Eliminar" class="iconos">
                    </button>

                    <!-- Modal Eliminar -->
                    <div class="modal fade" id="modalEliminar{{$x->id_evento}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/eventos/'.$x->id_evento)}}">
                        {{csrf_field()}}
                        {{method_field('DELETE')}}
                        <div class="mb-3">
                            ¿Desea eliminar la noticia: {{$x->titulo}}?
                            <input type="hidden" name="titulo" value="{{$x->titulo}}">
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
                    <!--Fin Modal Eliminar -->

                    <!-- Botón Modificar -->
                    <button style="margin-top: 5px;" type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalModificar{{$x->id_evento}}">
                    <img src="/imagenes/iconos/editar-icono.png" alt="Modificar" class="iconos">
                    </button>

                    <!-- Modal Modifcar -->
                    <div class="modal fade" id="modalModificar{{$x->id_evento}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modificar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/eventos/'.$x->id_evento)}}" enctype="multipart/form-data">
                        {{csrf_field()}}
                        {{method_field('PUT')}}
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">ID Evento</label>
                            <input readonly type="number" name="id_evento" value="{{$x->id_evento}}" placeholder="Ingrese un título" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Categoria</label>
                            <select required name="categoria" value="{{$x->categoria}}" class="form-select" aria-label="Default select example">
                            <option selected>Selecciona una categoria</option>
                            @foreach($categorias as $y)
                            <option value=" {{$y->id_categoria}} "> {{$y->nombre}} </option>
                            @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Título</label>
                            <input required type="text" name="titulo" value="{{$x->titulo}}" placeholder="Ingrese un título" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Subtítulo</label>
                            <input required type="text" name="subtitulo" value="{{$x->subtitulo}}" placeholder="Ingrese un subtítulo" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Fecha y Hora</label>
                            <input required type="datetime-local" name="fecha_hora" value="{{$x->fecha_hora}}" class="form-control" id="exampleInputPassword1">
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Descripción</label>
                            <textarea required name="descripcion" value="{{$x->descripcion}}" class="form-control" aria-label="With textarea"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Dirección</label>
                            <textarea name="direccion" value="{{$x->direccion}}" class="form-control" aria-label="With textarea"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="exampleInputPassword1" class="form-label">Nota</label>
                            <textarea required name="nota" value="{{$x->nota}}" class="form-control" aria-label="With textarea"></textarea>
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
                    <!--Fin Modal Eliminar -->

                    </td>
                    @endif
                    <!-- Fin Condición columna Acciones (user admin) -->
                    </tr>
                    @endforeach
                </tbody>
                </table>
                <!-- Fin Tabla Evento -->

                
        </div>
    </div>
</x-app-layout>
