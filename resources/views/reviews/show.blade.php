<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        @foreach($review as $x)
        {{$x->titulo}}
        @endforeach
        </h2>
    </x-slot>

    <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
        
        <!-- Tabla Review (plantilla show) -->
        <table class="table table-striped table-primary">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Título</th>
                    <th scope="col">Subtítulo</th>
                    <th scope="col">Entradilla</th>
                    <th scope="col">Cuerpo</th>
                    <th scope="col">Conclusión</th>
                    <th scope="col">Calificación</th>
                    <!-- Condición Columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <th>Acciones</th>
                    @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($review as $x)
                    <tr>
                    <th scope="row"> {{$loop->iteration}} </th>
                    <td> {{$x->autor}} </td>
                    <td> {{$x->fecha_hora}} </td>
                    <td> {{$x->categoria}} </td>
                    <td> {{$x->titulo}} </td>
                    <td> {{$x->subtitulo}} </td>
                    <td> {{$x->entradilla}} </td>
                    <td> {{$x->cuerpo}} </td>
                    <td> {{$x->conclusion}} </td>
                    <td> {{$x->calificacion}} </td>
                    <!-- Condición Columna Acciones (user admin) -->
                    @if(auth()->user()->is_admin)
                    <td>


                    <!-- Botón Eliminar -->
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_review}}">
                    <img src="/imagenes/iconos/eliminar-icono.png" alt="Eliminar" class="iconos">
                    </button>

                    <!-- Modal Eliminar -->
                    <div class="modal fade" id="modalEliminar{{$x->id_review}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/reviews/'.$x->id_review)}}">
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
                    <!-- Final Modal Eliminar -->


                    <!-- Botón Modificar -->
                    <button style="margin-top: 5px;" type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalModificar{{$x->id_review}}">
                    <img src="/imagenes/iconos/editar-icono.png" alt="Modificar" class="iconos">
                    </button>

                    <!-- Modal Modificar -->
                    <div class="modal fade" id="modalModificar{{$x->id_review}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modificar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                            <form method="POST" action="{{ url('/reviews/'.$x->id_review)}}" enctype="multipart/form-data">
                            {{csrf_field()}}
                            {{method_field('PUT')}}
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">ID Review</label>
                                <input readonly type="number" name="id_review" value="{{$x->id_review}}" class="form-control" id="exampleInputPassword1">
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputEmail1" class="form-label">Autor</label>
                                <select required name="autor" value="{{$x->autor}}" class="form-select" aria-label="Default select example">
                                <option selected>Selecciona un autor</option>
                                @foreach($autores as $z)
                                <option value="{{$z->id}}"> {{$z->name}} </option>
                                @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Fecha y Hora</label>
                                <input required type="datetime-local" name="fecha_hora" value="{{$x->fecha_hora}}" class="form-control" id="exampleInputPassword1">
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
                                <label for="exampleInputPassword1" class="form-label">Entradilla</label>
                                <textarea required name="entradilla" value="{{$x->id_entradilla}}" class="form-control" aria-label="With textarea"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Cuerpo</label>
                                <textarea required name="cuerpo" value="{{$x->cuerpo}}" class="form-control" aria-label="With textarea"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Conclusión</label>
                                <textarea required name="conclusion" value="{{$x->conclusion}}" class="form-control" aria-label="With textarea"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="exampleInputPassword1" class="form-label">Calificación</label>
                                <input required type="number" name="calificacion" value="{{$x->calificacion}}" max="10" placeholder="Ingrese una calificación" class="form-control" id="exampleInputPassword1">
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
                    <!-- Fin Condición columna Acciones (user admin) -->
                    </tr>
                    @endforeach
                </tbody>
                </table>
                <!-- Fin Tabla Review -->

                @foreach($review as $x) <!-- Foreach Comentarios -->
                <div>
                    <button style="display: flex; justify-content: center; align-items: center;" class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">Entrar a la Sección de Comentarios
                    <img src="/imagenes/iconos/comentarios-icono.png" alt="Agregar" class="iconos" style=" float:right; margin-left:5px;">
                    </button>

                    <div style="width: 500px;" class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                    <div class="offcanvas-header" style="border-bottom: black solid 2px;">
                        <h5 id="offcanvasRightLabel" >Comentarios</h5>

                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div class="offcanvas-body">

                        <!-- Button trigger modal -->
                        <button style="display: flex; justify-content: center; align-items: center; margin-bottom: 25px;" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalComentario{{$x->id_review}}">
                        Añadir Comentario
                        <img src="/imagenes/iconos/agregar-icono.png" alt="Agregar" class="iconos" style=" float:right; margin-left:5px;">
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="modalComentario{{$x->id_review}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Añadir Comentario</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                
                                <form method="POST" action="{{ url('/reviews')}}">
                                {{ csrf_field() }}
                                <div class="mb-3">
                                    <input type="hidden" name="usuario" value="{{auth()->user()->id}}" class="form-control" id="exampleInputPassword1">
                                </div>
                                <div class="mb-3">
                                    <input type="hidden" name="fecha_hora" class="form-control" id="exampleInputPassword1">
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label">Mensaje</label>
                                    <input required type="text" name="mensaje" class="form-control" id="exampleInputPassword1">
                                </div>
                                <div class="mb-3">
                                    <input required type="hidden" name="review" value="{{$x->id_review}}" class="form-control" id="exampleInputPassword1">
                                </div>
                                <div class="mb-3">
                                    <input required type="hidden" name="condicion" value="comentario" class="form-control" id="exampleInputPassword1">
                                </div>
                                
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="submit" class="btn btn-primary">Comentar</button>
                                </form>
                            </div>
                            </div>
                        </div>
                        </div>

                        @foreach($comentarios as $com)
                        <ol>
                            <li>
                                <div>
                                <strong>{{$com->usuario}} - Fecha:{{$com->fecha_hora}} </strong>
                                </div>
                                <div style="border-bottom: #0d6efd solid 2px;">
                                {{$com->mensaje}}
                                </div>
                            </li>
                        </ol>
                        @endforeach
                    </div>
                    </div>
                </div>
                @endforeach <!--Fin foreach comentarios-->
                
        </div>
    </div>
</x-app-layout>
