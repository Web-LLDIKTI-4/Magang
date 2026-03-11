<?php

if (! function_exists('deleteButton')) {
    /**
     * Generate delete button HTML for DataTables using x-button component
     *
     * @param  string|int  $id  ID record yang akan dihapus
     * @param  string  $url  URL endpoint destroy (tanpa ID)
     * @param  string  $tableId  ID DataTable untuk reload setelah hapus
     * @param  string|null  $idField  Nama field ID untuk request (null = auto dari url, e.g. kecamatan/destroy -> id_kecamatan)
     * @param  string  $method  HTTP method (default: PUT)
     * @param  string  $icon  Icon class (default: ri-delete-bin-line)
     * @return string
     */
    function deleteButton($id, $url, $tableId, $idField = null, $method = 'PUT', $icon = 'ri-delete-bin-line')
    {
        // Auto-detect idField dari URL jika tidak disediakan
        // e.g. kecamatan/destroy -> id_kecamatan, mahasiswa/destroy -> id_mahasiswa
        if ($idField === null) {
            $urlParts = explode('/', trim($url, '/'));
            $resource = $urlParts[0] ?? 'id';
            $idField = 'id_'.$resource;
        }

        return view('components.button', [
            'class' => 'btn-danger',
            'icon' => $icon,
            'title' => 'Hapus',
            'deleteId' => $id,
            'deleteUrl' => $url,
            'deleteTable' => $tableId,
            'deleteMethod' => $method,
            'deleteIdField' => $idField,
            'type' => 'link',
            'route' => 'javascript:void(0)',
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('editButton')) {
    /**
     * Generate edit button HTML for DataTables (modal) using x-button component
     *
     * @param  string  $url  URL untuk load form edit
     * @param  string  $title  Title button
     * @param  string  $icon  Icon class (default: ri-edit-box-line)
     * @param  string  $modal  Modal ID (default: modalku)
     * @return string
     */
    function editButton($url, $title = 'Edit', $icon = 'ri-edit-box-line', $modal = 'modalku')
    {
        return view('components.button', [
            'class' => 'btn-warning',
            'icon' => $icon,
            'title' => $title,
            'modal' => $modal,
            'modalSrc' => $url,
            'type' => 'button',
            'route' => 'javascript:void(0)',
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('viewButton')) {
    /**
     * Generate view button HTML for DataTables - navigates to another page
     *
     * @param  string  $url  URL tujuan
     * @param  string  $title  Title button
     * @param  string  $icon  Icon class (default: ri-eye-line)
     * @return string
     */
    function viewButton($url, $title = 'Lihat Data', $icon = 'ri-eye-line')
    {
        return view('components.button', [
            'class' => 'btn-info',
            'icon' => $icon,
            'title' => $title,
            'type' => 'link',
            'route' => $url,
            'slot' => '',
        ])->render();
    }
}

if (! function_exists('actionButtons')) {
    /**
     * Generate action buttons wrapper
     *
     * @param  string  ...$buttons  Button HTML strings
     * @return string
     */
    function actionButtons(...$buttons)
    {
        return '<div class="d-flex gap-1">'.implode(' ', $buttons).'</div>';
    }
}

/*
|--------------------------------------------------------------------------
| Response Helpers
|--------------------------------------------------------------------------
| Helper functions untuk response JSON yang konsisten
*/

if (! function_exists('responseSuccess')) {
    /**
     * Return success JSON response
     *
     * @param  string  $message  Pesan sukses
     * @param  array  $data  Data tambahan (optional)
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseSuccess($message = 'Berhasil', $data = [], $code = 200)
    {
        return response()->json(array_merge([
            'success' => true,
            'message' => $message,
        ], $data), $code);
    }
}

if (! function_exists('responseError')) {
    /**
     * Return error JSON response
     *
     * @param  string  $message  Pesan error
     * @param  array  $errors  Validation errors (optional)
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseError($message = 'Gagal', $errors = [], $code = 200)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }
}

if (! function_exists('responseWarning')) {
    /**
     * Return warning JSON response
     *
     * @param  string  $message  Pesan warning
     * @param  int  $code  HTTP status code (default: 200)
     * @return \Illuminate\Http\JsonResponse
     */
    function responseWarning($message = 'Perhatian', $code = 200)
    {
        return response()->json([
            'success' => false,
            'warning' => true,
            'message' => $message,
        ], $code);
    }
}

/*
|--------------------------------------------------------------------------
| Text Formatting Helpers
|--------------------------------------------------------------------------
| Helper functions untuk formatting text
*/

if (! function_exists('formatText')) {
    /**
     * Format text with nl2br and htmlspecialchars
     *
     * @param  string|null  $text  Text to format
     * @param  bool  $escapeHtml  Whether to escape HTML (default: true)
     * @return string
     */
    function formatText($text, $escapeHtml = true)
    {
        if (empty($text)) {
            return '';
        }

        // Escape HTML jika diperlukan
        if ($escapeHtml) {
            $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
        }

        // Convert newlines to <br> tags
        return nl2br($text);
    }
}
