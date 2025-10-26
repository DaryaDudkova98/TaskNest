<div id="filter-modal" class="modal">
    <div class="modal-content">
        <h5>🔍 Фильтр одной задачи</h5>

        <form method="GET" action="/tasks">
            <input type="hidden" name="mode" value="single">
            <input type="hidden" name="filter" value="next">


            <div class="input-field">
                <select name="status">
                    <option value="">Любой статус</option>
                    <option value="not_started">⚠️ Не начата</option>
                    <option value="in_progress">🏃 В процессе</option>
                    <option value="done">✅ Завершена</option>
                    <option value="on_hold">⏸ Приостановлена</option>
                </select>
                <label>Статус</label>
            </div>

            <div class="input-field">
                <input type="date" name="due_date" id="due_date">
                <label for="due_date" class="active">Срок выполнения</label>
            </div>

            <button class="btn  #26a69a" type="submit">Применить</button>
        </form>
    </div>
</div>
