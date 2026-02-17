<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\ContentBlock;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ContentBlockController extends Controller
{
    public function index($pageId)
    {
        $page = Page::findOrFail($pageId);
        $blocks = $page->contentBlocks()->orderBy('order')->get();
        return view('admin.content_blocks.index', compact('page', 'blocks'));
    }

    public function create($pageId)
    {
        $page = Page::findOrFail($pageId);
        $types = [
            'banner' => 'Banner rotativo',
            'texto' => 'Texto',
            'portafolio' => 'Portafolio (galería, inputs, tablas)',
            'banner_fijo' => 'Banner fijo con texto encima',
            'html' => 'Código HTML/CSS personalizado',
            'productos' => 'Productos',
            'categorias' => 'Categorías',
            'eventos' => 'Eventos'
        ];
        return view('admin.content_blocks.create', compact('page', 'types'));
    }

    public function store(Request $request, $pageId)
    {
        $page = Page::findOrFail($pageId);

        $request->merge(['is_active' => $request->has('is_active')]);

        $request->validate([
            'type' => 'required|in:banner,texto,portafolio,banner_fijo,html,productos,categorias,eventos',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $content = [];
        $styles = [];

        switch ($request->type) {
            case 'banner':
                $request->validate([
                    'images.*' => 'required|image|max:2048',
                    'styles.height' => 'nullable|string|max:20',
                    'styles.width' => 'nullable|string|max:20',
                ]);

                $imagesPaths = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $imagesPaths[] = $image->store('banners', 'public');
                    }
                }
                $content['images'] = $imagesPaths;
                $styles['height'] = $request->input('styles.height', '300px');
                $styles['width'] = $request->input('styles.width', '100%');
                break;

            case 'texto':
                $request->validate([
                    'content.text' => 'required|string',
                    'styles.color' => 'nullable|string|max:20',
                    'styles.font_size' => 'nullable|string|max:20',
                ]);
                $content['text'] = $request->input('content.text');
                $styles['color'] = $request->input('styles.color', '#000000');
                $styles['font_size'] = $request->input('styles.font_size', '16px');
                break;

            case 'portafolio':
                $request->validate([
                    'images.*' => 'image|max:2048',
                    'content.description' => 'nullable|string',
                    'content.table' => 'nullable|string',
                ]);

                $imagesPaths = [];
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $imagesPaths[] = $image->store('portafolio', 'public');
                    }
                }
                $content['images'] = $imagesPaths;
                $content['description'] = $request->input('content.description', '');
                $content['table'] = $request->input('content.table', '');
                break;

            case 'banner_fijo':
                $request->validate([
                    'image' => 'required|image|max:2048',
                    'content.text' => 'nullable|string',
                    'styles.position' => 'nullable|string|max:20',
                    'styles.height' => 'nullable|string|max:20',
                    'styles.width'  => 'nullable|string|max:20',
                ]);

                if ($request->hasFile('image')) {
                    $content['image'] = $request->file('image')->store('banners_fijos', 'public');
                }
                $content['text'] = $request->input('content.text', '');
                $styles['position'] = $request->input('styles.position', 'center');
                $styles['height']   = $request->input('styles.height', '300px');
                $styles['width']    = $request->input('styles.width', '100%');
                break;

            case 'html':
                $request->validate([
                    'content.html' => 'required|string',
                    'styles.css' => 'nullable|string',
                ]);
                $content['html'] = $request->input('content.html');
                $styles['css'] = $request->input('styles.css', '');
                break;

            case 'productos':
                $content['show_all'] = $request->input('content.show_all') ? true : false;
                break;

            case 'categorias':
                // No se especifica contenido aún
                break;

            case 'eventos':
                $request->validate([
                    'content.title' => 'required|string|max:255',
                    'content.date' => 'nullable|date',
                     'content.end_date' => 'nullable|date|after_or_equal:content.date',
                    'content.time' => 'nullable|string|max:10',
                    'content.description' => 'nullable|string',
                    'content.url' => 'nullable|url',
                    'image' => 'nullable|image|max:2048',
                    'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg|max:102400',
                    'styles.text_color' => 'nullable|string|max:20',
                    'styles.card_color' => 'nullable|string|max:20',
                ]);

                if ($request->hasFile('image')) {
                    $content['image'] = $request->file('image')->store('eventos', 'public');
                }
                if ($request->hasFile('video')) {
                    $content['video'] = $request->file('video')->store('eventos', 'public');
                }

                $content['title'] = $request->input('content.title');
                $content['date'] = $request->input('content.date');
                $content['end_date'] = $request->input('content.end_date');
                $content['time'] = $request->input('content.time');
                $content['description'] = $request->input('content.description');
                $content['url'] = $request->input('content.url');
                $styles['text_color'] = $request->input('styles.text_color', '#000000');
                $styles['card_color'] = $request->input('styles.card_color', '#ffffff');
                break;
        }

        ContentBlock::create([
            'page_id' => $page->id,
            'type' => $request->type,
            'content' => $content,
            'styles' => $styles,
            'order' => $request->order ?? 0,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.content_blocks.index', $page->id)
            ->with('success', 'Contenido creado correctamente');
    }

    public function edit($pageId, $id)
    {
        $page = Page::findOrFail($pageId);
        $block = ContentBlock::findOrFail($id);
        $types = [
            'banner' => 'Banner rotativo',
            'texto' => 'Texto',
            'portafolio' => 'Portafolio (galería, inputs, tablas)',
            'banner_fijo' => 'Banner fijo con texto encima',
            'html' => 'Código HTML/CSS personalizado',
            'productos' => 'Productos',
            'categorias' => 'Categorías',
            'eventos' => 'Eventos'
        ];
        return view('admin.content_blocks.edit', compact('page', 'block', 'types'));
    }

    public function update(Request $request, $pageId, $id)
    {
        $page = Page::findOrFail($pageId);
        $block = ContentBlock::findOrFail($id);

        $request->merge(['is_active' => $request->has('is_active')]);

        $request->validate([
            'type' => 'required|in:banner,texto,portafolio,banner_fijo,html,productos,categorias,eventos',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $content = $block->content ?? [];
        $styles = $block->styles ?? [];

        switch ($request->type) {
            // (Todo el código existente de update que ya tienes)
            // ...
            case 'banner':
    $request->validate([
        'images.*' => 'image|max:2048',
        'replace_images.*' => 'image|max:2048',
        'remove_images' => 'array',
        'remove_images.*' => 'string',
        'styles.height' => 'nullable|string|max:20',
        'styles.width'  => 'nullable|string|max:20',
    ]);

    // 1) Empezamos de las existentes
    $existing = $content['images'] ?? [];

    // 2) Quitar marcadas
    $toRemove = collect($request->input('remove_images', []));
    if ($toRemove->isNotEmpty()) {
        $existing = collect($existing)->reject(function($path) use ($toRemove){
            if ($toRemove->contains($path)) {
                \Storage::disk('public')->delete($path);
                return true;
            }
            return false;
        })->values()->all();
    }

    // 3) Reemplazar (clave = path viejo)
    if ($request->hasFile('replace_images')) {
        foreach ($request->file('replace_images') as $oldPath => $file) {
            // Si esa imagen existe en el arreglo, guardamos la nueva y sustituimos
            $idx = array_search($oldPath, $existing, true);
            if ($idx !== false) {
                $newPath = $file->store('banners', 'public');
                \Storage::disk('public')->delete($oldPath);
                $existing[$idx] = $newPath;
            }
        }
    }

    // 4) Agregar nuevas
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $existing[] = $file->store('banners', 'public');
        }
    }

    $content['images'] = array_values($existing);
    $styles['height']  = $request->input('styles.height', $styles['height'] ?? '300px');
    $styles['width']   = $request->input('styles.width',  $styles['width']  ?? '100%');
    break;


            case 'texto':
                $request->validate([
                    'content.text' => 'required|string',
                    'styles.color' => 'nullable|string|max:20',
                    'styles.font_size' => 'nullable|string|max:20',
                ]);
                $content['text'] = $request->input('content.text');
                $styles['color'] = $request->input('styles.color', $styles['color'] ?? '#000000');
                $styles['font_size'] = $request->input('styles.font_size', $styles['font_size'] ?? '16px');
                break;

          case 'portafolio':
    $request->validate([
        'images.*' => 'image|max:2048',
        'replace_images.*' => 'image|max:2048',
        'remove_images' => 'array',
        'remove_images.*' => 'string',
        'content.description' => 'nullable|string',
        'content.table' => 'nullable|string',
    ]);

    // 1) Empezamos de las existentes
    $existing = $content['images'] ?? [];

    // 2) Quitar marcadas
    $toRemove = collect($request->input('remove_images', []));
    if ($toRemove->isNotEmpty()) {
        $existing = collect($existing)->reject(function($path) use ($toRemove){
            if ($toRemove->contains($path)) {
                \Storage::disk('public')->delete($path);
                return true;
            }
            return false;
        })->values()->all();
    }

    // 3) Reemplazar (clave = path viejo)
    if ($request->hasFile('replace_images')) {
        foreach ($request->file('replace_images') as $oldPath => $file) {
            $idx = array_search($oldPath, $existing, true);
            if ($idx !== false) {
                $newPath = $file->store('portafolio', 'public');
                \Storage::disk('public')->delete($oldPath);
                $existing[$idx] = $newPath;
            }
        }
    }

    // 4) Agregar nuevas
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $file) {
            $existing[] = $file->store('portafolio', 'public');
        }
    }

    $content['images']      = array_values($existing);
    $content['description'] = $request->input('content.description', $content['description'] ?? '');
    $content['table']       = $request->input('content.table', $content['table'] ?? '');
    break;

            case 'banner_fijo':
                $request->validate([
                    'image' => 'image|max:2048',
                    'content.text' => 'nullable|string',
                    'styles.position' => 'nullable|string|max:20',
                    'styles.height' => 'nullable|string|max:20',
                    'styles.width'  => 'nullable|string|max:20',
                ]);
                if ($request->hasFile('image')) {
                    if (isset($content['image'])) {
                        Storage::disk('public')->delete($content['image']);
                    }
                    $content['image'] = $request->file('image')->store('banners_fijos', 'public');
                }
                $content['text'] = $request->input('content.text', $content['text'] ?? '');
                $styles['position'] = $request->input('styles.position', $styles['position'] ?? 'center');
                $styles['height']   = $request->input('styles.height', $styles['height'] ?? '300px');
                 $styles['width']    = $request->input('styles.width',  $styles['width']  ?? '100%');
                break;

            case 'html':
                $request->validate([
                    'content.html' => 'required|string',
                    'styles.css' => 'nullable|string',
                ]);
                $content['html'] = $request->input('content.html', $content['html'] ?? '');
                $styles['css'] = $request->input('styles.css', $styles['css'] ?? '');
                break;
            case 'eventos':
                $request->validate([
                    'content.title' => 'required|string|max:255',
                    'content.date' => 'nullable|date',
                    'content.end_date' => 'nullable|date|after_or_equal:content.date', 
                    'content.time' => 'nullable|string|max:10',
                    'content.description' => 'nullable|string',
                    'content.url' => 'nullable|url',
                    'image' => 'nullable|image|max:2048',
                    'video' => 'nullable|mimetypes:video/mp4,video/webm,video/ogg|max:102400',
                    'styles.text_color' => 'nullable|string|max:20',
                    'styles.card_color' => 'nullable|string|max:20',
                ]);

                if ($request->hasFile('image')) {
                    if (isset($content['image'])) {
                        Storage::disk('public')->delete($content['image']);
                    }
                    $content['image'] = $request->file('image')->store('eventos', 'public');
                }
                                   if ($request->has('remove_video') && !empty($block->content['video'])) {
        Storage::disk('public')->delete($block->content['video']);
        unset($content['video']);
    }
                    if ($request->hasFile('video')) {
                    if (isset($content['video'])) {
                        Storage::disk('public')->delete($content['video']);
                    }
                    $content['video'] = $request->file('video')->store('eventos', 'public');
                }

                $content['title'] = $request->input('content.title');
                $content['date'] = $request->input('content.date');
                $content['end_date'] = $request->input('content.end_date');
                $content['time'] = $request->input('content.time');
                $content['description'] = $request->input('content.description');
                $content['url'] = $request->input('content.url');
                $styles['text_color'] = $request->input('styles.text_color', $styles['text_color'] ?? '#000000');
                $styles['card_color'] = $request->input('styles.card_color', $styles['card_color'] ?? '#ffffff');
                break;
        }

        $block->update([
            'type' => $request->type,
            'content' => $content,
            'styles' => $styles,
            'order' => $request->order ?? $block->order,
            'is_active' => $request->is_active ?? $block->is_active,
        ]);

        return redirect()->route('admin.content_blocks.index', $page->id)
            ->with('success', 'Contenido actualizado correctamente');
    }

    public function destroy($pageId, $id)
    {
        $block = ContentBlock::findOrFail($id);

        if (in_array($block->type, ['banner', 'portafolio', 'banner_fijo', 'eventos'])) {
            if ($block->type === 'banner' && isset($block->content['images'])) {
                foreach ($block->content['images'] as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            if ($block->type === 'portafolio' && isset($block->content['images'])) {
                foreach ($block->content['images'] as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            if ($block->type === 'banner_fijo' && isset($block->content['image'])) {
                Storage::disk('public')->delete($block->content['image']);
            }

            if ($block->type === 'eventos' && isset($block->content['image'])) {
                Storage::disk('public')->delete($block->content['image']);
            }
        }

        $block->delete();

        return redirect()->route('admin.content_blocks.index', $pageId)
            ->with('success', 'Contenido eliminado correctamente');
    }
}
