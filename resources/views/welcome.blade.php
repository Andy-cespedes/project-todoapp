@extends('\layouts.main') 
@section('main-section')
<div class="container">
    <div class="d-flex justify-content-between align-items-center my-5"> 
        <div class="h2">Tareas</div>
        <a href="{{route("todo.create")}}" class="btn btn-success btn-lg">Agregar Tarea</a>
    </div>
    <table class="table table-striped table-dark">
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Fecha de Vencimiento</th>
            <th>Acción</th>
        </tr>
        @foreach($todos as $todo)
            <tr>
                <td>{{$todo->name}}</td>
                <td>{{$todo->work}}</td>
                <td>{{$todo->duedate}}</td>
                <td>
                    <a href="{{route("todo.edit",$todo->id)}}" class="btn btn-warning btn-sm">Actualizar</a>
                    <a href="{{route("todo.delete",$todo->id)}}" class="btn btn-secondary btn-sm">Eliminar</a>
                </td>
            </tr>
        @endforeach        
    </table>
    @if($todos->isEmpty())
        <div class="alert alert-info text-center">
            No hay tareas registradas. ¡Agrega tu primera tarea!
        </div>
    @endif
</div>
@endsection