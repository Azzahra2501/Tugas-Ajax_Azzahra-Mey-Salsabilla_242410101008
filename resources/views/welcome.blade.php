<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Dailo</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, Helvetica, sans-serif;
            background:#f5f7fb;
            min-height:100vh;
            padding:50px 20px;
            color:#1e293b;
        }

        .container{
            max-width:850px;
            margin:auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
        }

        .title{
            font-size:38px;
            font-weight:700;
        }

        .subtitle{
            color:#64748b;
            margin-top:5px;
        }

        .logout-btn{
            background:#111827;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:12px;
            cursor:pointer;
        }

        .card{
            background:white;
            padding:25px;
            border-radius:24px;
            box-shadow:0 10px 40px rgba(0,0,0,0.05);
            margin-bottom:25px;
        }

        .form-group{
            display:grid;
            grid-template-columns:2fr 1fr 1fr auto;
            gap:15px;
        }

        input, select{
            padding:15px;
            border:1px solid #e2e8f0;
            border-radius:14px;
            outline:none;
            font-size:15px;
        }

        .add-btn{
            background:#111827;
            color:white;
            border:none;
            padding:15px 22px;
            border-radius:14px;
            cursor:pointer;
            font-weight:600;
        }

        .task-item{
            background:white;
            padding:20px;
            border-radius:20px;
            margin-bottom:18px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            box-shadow:0 5px 20px rgba(0,0,0,0.04);
        }

        .task-left{
            display:flex;
            gap:18px;
            align-items:center;
        }

        .checkbox{
            width:22px;
            height:22px;
            cursor:pointer;
        }

        .task-title{
            font-size:18px;
            font-weight:600;
        }

        .done{
            text-decoration:line-through;
            opacity:0.5;
        }

        .task-meta{
            font-size:13px;
            color:#64748b;
            margin-top:5px;
        }

        .task-actions{
            display:flex;
            gap:10px;
        }

        .edit-btn{
            background:#e2e8f0;
            border:none;
            padding:10px 14px;
            border-radius:10px;
            cursor:pointer;
        }

        .delete-btn{
            background:#ef4444;
            color:white;
            border:none;
            padding:10px 14px;
            border-radius:10px;
            cursor:pointer;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:20px;
            margin-bottom:25px;
        }

        .stat-card{
            background:white;
            padding:25px;
            border-radius:22px;
            box-shadow:0 5px 20px rgba(0,0,0,0.04);
        }

        .stat-title{
            color:#64748b;
            margin-bottom:10px;
        }

        .stat-value{
            font-size:32px;
            font-weight:700;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="topbar">
        <div>
            <div class="title">Dailo</div>
            <div class="subtitle">Minimalist productivity dashboard</div>
        </div>

        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn">Logout</button>
            </form>
        @endauth
    </div>

    <div class="stats">

        <div class="stat-card">
            <div class="stat-title">Total Tasks</div>
            <div class="stat-value" id="totalTask">
                {{ $tasks->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Completed</div>
            <div class="stat-value">
                {{ $tasks->where('is_done', true)->count() }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-title">Pending</div>
            <div class="stat-value">
                {{ $tasks->where('is_done', false)->count() }}
            </div>
        </div>

    </div>

    <div class="card">

        <div class="form-group">

            <input type="text" id="title" placeholder="Task title">

            <select id="category">
                <option value="Work">Work</option>
                <option value="Study">Study</option>
                <option value="Personal">Personal</option>
            </select>

            <input type="date" id="deadline">

            <button class="add-btn" id="addTask">
                Add
            </button>

        </div>

    </div>

    <div id="taskList">

        @foreach($tasks as $task)

            <div class="task-item" id="task-{{ $task->id }}">

                <div class="task-left">

                    <input
                        type="checkbox"
                        class="checkbox toggleTask"
                        data-id="{{ $task->id }}"
                        {{ $task->is_done ? 'checked' : '' }}
                    >

                    <div>

                        <div class="task-title {{ $task->is_done ? 'done' : '' }}">
                            {{ $task->title }}
                        </div>

                        <div class="task-meta">
                            {{ $task->category }} |
                            {{ $task->deadline }}
                        </div>

                    </div>

                </div>

                <div class="task-actions">

                    <button
                        class="delete-btn deleteTask"
                        data-id="{{ $task->id }}"
                    >
                        Delete
                    </button>

                </div>

            </div>

        @endforeach

    </div>

</div>

<script>

$.ajaxSetup({
    headers:{
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$('#addTask').click(function(){

    let title = $('#title').val();
    let category = $('#category').val();
    let deadline = $('#deadline').val();

    $.ajax({

        url:'/tasks/store',
        method:'POST',

        data:{
            title:title,
            category:category,
            deadline:deadline
        },

        success:function(data){

            $('#taskList').prepend(`

                <div class="task-item" id="task-${data.id}">

                    <div class="task-left">

                        <input
                            type="checkbox"
                            class="checkbox toggleTask"
                            data-id="${data.id}"
                        >

                        <div>

                            <div class="task-title">
                                ${data.title}
                            </div>

                            <div class="task-meta">
                                ${data.category} |
                                ${data.deadline}
                            </div>

                        </div>

                    </div>

                    <div class="task-actions">

                        <button
                            class="delete-btn deleteTask"
                            data-id="${data.id}"
                        >
                            Delete
                        </button>

                    </div>

                </div>

            `);

            $('#title').val('');
            $('#deadline').val('');

        }

    });

});

$(document).on('click', '.deleteTask', function(){

    let id = $(this).data('id');

    $.ajax({

        url:'/tasks/delete/' + id,
        method:'DELETE',

        success:function(){

            $('#task-' + id).remove();

        }

    });

});

$(document).on('click', '.toggleTask', function(){

    let id = $(this).data('id');

    $.ajax({

        url:'/tasks/toggle/' + id,
        method:'PUT',

        success:function(){

            location.reload();

        }

    });

});

</script>

</body>
</html>