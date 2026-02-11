$(document).ready(function() {
    $('#filterForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: 'logic.php', 
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'html', 
            beforeSend: function() {
                $('#table-context').html('<div class="loading">Загрузка...</div>');
            },
            success: function(response) {
                // Обновляем таблицу
                $('#table-context').html(response);
            },
            error: function(xhr) {
                $('#table-context').html('<div class="error">Ошибка загрузки данных</div>');
            }
        });
    });
    
    $('#filterForm input, #filterForm select').on('input change', function() {
        $('#filterForm').trigger('submit');
    });
});