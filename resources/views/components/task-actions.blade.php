<div style="display: flex; gap: 1em;">

    <!-- Кнопка редактирования -->
    <a href="#edit-modal-{{ $task->id }}" @class(['btn-floating', 'btn-small', 'red', 'modal-trigger']) title="Редактировать">
        <i @class(['material-icons'])>create</i>
    </a>

    <!-- Вторая кнопка: зависит от режима -->
    @if($mode === 'active')
        <form method="POST" action="/tasks/{{ $task->id }}/complete">
            @csrf
            <button @class(['btn-small', 'blue']) type="submit">Завершить</button>
        </form>
    @elseif($mode === 'completed')
        <form method="POST" action="/tasks/{{ $task->id }}/restore">
            @csrf
            <button @class(['btn-small', 'amber']) type="submit">Вернуть</button>
        </form>
    @endif
    
</div>
