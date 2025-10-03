<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\ContentBlock;
use Illuminate\Support\Facades\Storage;

class ContentBlockController extends Controller
{
    // Listar todos los bloques de una página
    public function index($pageId)
    {
        $page = Page::findOrFail($pageId);
        $blocks = $page->contentBlocks()->orderBy('order')->get();

        return view('admin.content_blocks.index', compact('page', 'blocks'));
    }

    // Form para crear nuevo bloque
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
            'categorias' => 'Categorías' 
        ];
        return view('admin.content_blocks.create', compact('page', 'types'));
    }

    // Guardar nuevo bloque
    public function store(Request $request, $pageId)
    {
        $page = Page::findOrFail($pageId);

        $request->merge(['is_active' => $request->has('is_active')]);

        // Validación general
        $request->validate([
            'type' => 'required|in:banner,texto,portafolio,banner_fijo,html,productos,categorias',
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
                    // no hace falta contenido, se renderiza luego con @include
                   // $content['show_all'] = true;  siempre mostrar todos los productos
                    $content['show_all'] = $request->input('content.show_all') ? true : false;

                    break;
            
                case 'categorias':
                    // idem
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

    // Form para editar bloque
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
            'categorias' => 'Categorías' 
        ];
        return view('admin.content_blocks.edit', compact('page', 'block', 'types'));
    }

    // Actualizar bloque
    public function update(Request $request, $pageId, $id)
    {
        $page = Page::findOrFail($pageId);
        $block = ContentBlock::findOrFail($id);

        $request->merge(['is_active' => $request->has('is_active')]);

        $request->validate([
            'type' => 'required|in:banner,texto,portafolio,banner_fijo,html,productos,categorias',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $content = $block->content ?? [];
        $styles = $block->styles ?? [];

        switch ($request->type) {
            case 'banner':
                $request->validate([
                    'images.*' => 'image|max:2048',
                    'styles.height' => 'nullable|string|max:20',
                    'styles.width' => 'nullable|string|max:20',
                ]);
                if ($request->hasFile('images')) {
                    if (isset($content['images'])) {
                        foreach ($content['images'] as $oldImage) {
                            Storage::disk('public')->delete($oldImage);
                        }
                    }
                    $imagesPaths = [];
                    foreach ($request->file('images') as $image) {
                        $imagesPaths[] = $image->store('banners', 'public');
                    }
                    $content['images'] = $imagesPaths;
                }
                $styles['height'] = $request->input('styles.height', $styles['height'] ?? '300px');
                $styles['width'] = $request->input('styles.width', $styles['width'] ?? '100%');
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
                    'content.description' => 'nullable|string',
                    'content.table' => 'nullable|string',
                ]);
                if ($request->hasFile('images')) {
                    if (isset($content['images'])) {
                        foreach ($content['images'] as $oldImage) {
                            Storage::disk('public')->delete($oldImage);
                        }
                    }
                    $imagesPaths = [];
                    foreach ($request->file('images') as $image) {
                        $imagesPaths[] = $image->store('portafolio', 'public');
                    }
                    $content['images'] = $imagesPaths;
                }
                $content['description'] = $request->input('content.description', $content['description'] ?? '');
                $content['table'] = $request->input('content.table', $content['table'] ?? '');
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

    // Eliminar bloque
    public function destroy($pageId, $id)
    {
        $block = ContentBlock::findOrFail($id);

        if (in_array($block->type, ['banner', 'portafolio', 'banner_fijo'])) {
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
        }

        $block->delete();

        return redirect()->route('admin.content_blocks.index', $pageId)
            ->with('success', 'Contenido eliminado correctamente');
    }
}
