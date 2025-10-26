<div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 2em; margin-bottom: 2em;">  

    <!-- Форма добавления задачи (слева) -->
    
    <form method="POST" action="/tasks" style="flex: 1;">
        @csrf
        <h5>Добавить задачу</h5>
        <div class="input-field">
            <input type="text" name="title" id="title" required>
            <label for="title">Название</label>
        </div>
        <div class="input-field">
            <textarea name="description" id="description" class="materialize-textarea"></textarea>
            <label for="description">Описание</label>
        </div>
        <input type="hidden" name="status" value="not_started">
        <div class="input-field">
            <input type="date" name="due_date" id="due_date">
            <label for="due_date" class="active">Срок выполнения</label>
        </div>
        <button class="btn waves-effect waves-light" type="submit">Добавить</button>
    </form>

    <!-- Форма фильтрации задач (справа) -->

    <form method="GET" action="/tasks" style="flex: 0 0 300px;">
        <h5>Фильтр задач</h5>
        <div style="display: flex; flex-direction: column; gap: 1em;">
            <label>
                <input name="filter" type="radio" value="all"
                    {{ request('filter') === 'all' || !request('filter') ? 'checked' : '' }}/>
                <span>Все задачи</span>
            </label>
            <div style="display: flex; align-items: center; gap: 1em; margin-bottom: 1em;">
            <label style="margin: 0;">
                <input name="filter" type="radio" value="next"
                    {{ request('filter') === 'next' ? 'checked' : '' }}/>
                <span>Просмотр одной задачи</span>
            </label>
                <a href="#filter-modal" class="btn-floating btn-small modal-trigger" title="Настроить фильтр" style="background-color: #26a69a;">
                    <i class="material-icons">arrow_drop_down_circle</i>
                </a>
            </div>
            <label>
                <input name="filter" type="radio" value="done"
                    {{ request('filter') === 'done' ? 'checked' : '' }}/>
                <span>Завершённые</span>
            </label>
        </div>
            <button type="submit"  class="btn waves-effect waves-light" style="margin-top: 1em;">Применить</button>
    </form>
</div>