@if($activeTasks->count())
    <h5 style="margin-top: 3em;">🟢 Активные задачи</h5>
    <ul @class(['collection'])>
        @foreach($activeTasks as $task)
            <li @class(['collection-item']) style="position: relative; padding-right: 3em;">
                
                 <!-- Основное содержимое -->
<strong>{{ $task->title }}</strong>
<p>{{ $task->description }}</p>

<form method="POST" action="/tasks/{{ $task->id }}/status" style="margin-bottom: 1em;">
    @csrf
    <label for="status-{{ $task->id }}">Статус:</label>
    <select name="status" id="status-{{ $task->id }}" onchange="this.form.submit()" style="margin-left: 0.5em;">
        <option value="not_started" {{ $task->status === 'not_started' ? 'selected' : '' }}>⚠️ Не начата</option>
        <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>🏃 В процессе</option>
        <option value="done" {{ $task->status === 'done' ? 'selected' : '' }}>✅ Завершена</option>
        <option value="on_hold" {{ $task->status === 'on_hold' ? 'selected' : '' }}>❌ Приостановлена</option>
    </select>
</form>

<p>
    Срок: {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('d.m.Y') : '—' }}
</p>

<!-- Кнопка удаления -->
<form method="POST" action="/tasks/{{ $task->id }}" style="position: absolute; top: 0.5em; right: 0.5em;">
    @csrf
    @method('DELETE')
    <button type="submit" @class(['btn-floating', 'btn-small', 'red']) title="Удалить" style="box-shadow: none;">
        <i @class(['material-icons'])>close</i>
    </button>
</form>

@include('components.task-actions', ['task' => $task, 'mode' => 'active'])

                <!-- Модальное окно редактирования -->
                <div id="edit-modal-{{ $task->id }}" class="modal">
                    <div class="modal-content">
                        <a href="#!" class="modal-close" style="position: absolute; top: 1em; right: 1em; font-size: 1.5em; color: #e53935;">✖</a>
                        <h5>Редактировать задачу</h5>

                        <form method="POST" action="/tasks/{{ $task->id }}">
                            @csrf
                            @method('PUT')

                        <div class="input-field">
                            <input type="text" name="title" value="{{ $task->title }}" disabled>
                            <label class="active">Название</label>
                        </div>

                        <div class="input-field">
                            <textarea name="description" class="materialize-textarea">{{ $task->description }}</textarea>
                            <label class="active">Описание</label>
                        </div>
                            <button type="submit" class="btn waves-effect waves-light" style="background-color: #26a69a;">СОХРАНИТЬ</button>
                        </form>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
@endif