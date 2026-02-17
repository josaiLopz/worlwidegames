<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FooterBlock;

class FooterController extends Controller
{
    public function show()
    {
        $footer = FooterBlock::first();
        return view('admin.footer.show', compact('footer'));
    }

    public function edit()
    {
        $footer = FooterBlock::first() ?? FooterBlock::create([]);
        return view('admin.footer.edit', compact('footer'));
    }

    public function update(Request $request)
    {
        $footer = FooterBlock::first() ?? new FooterBlock();

        $content = $request->input('content', []);
        $styles = $request->input('styles', []);

        // LOGO
        if ($request->hasFile('content.logo')) {
            $file = $request->file('content.logo');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('footer'), $fileName);
            $content['logo'] = 'footer/' . $fileName;
        } else {
            $content['logo'] = $footer->content['logo'] ?? null;
        }

        // REDES SOCIALES
        if (!empty($content['social'])) {
            foreach ($content['social'] as $index => $social) {
                // Archivo nuevo
                if ($request->hasFile("content.social.$index.icon")) {
                    $file = $request->file("content.social.$index.icon");
                    $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('footer/socials'), $fileName);
                    $content['social'][$index]['icon'] = 'footer/socials/' . $fileName;
                } else {
                    // Si no hay archivo nuevo, usar la imagen existente
                    $content['social'][$index]['icon'] = $social['icon_existing'] ?? null;
                }
                unset($content['social'][$index]['icon_existing']);
            }
        }

        // LINKS
        $linksInput = $content['links'] ?? [];
        if (!is_array($linksInput)) {
            $linksInput = json_decode($linksInput, true) ?: [];
        }

        $links = [];
        foreach ($linksInput as $link) {
            if (is_array($link) && !empty($link['name']) && !empty($link['url'])) {
                $links[] = [
                    'name' => $link['name'],
                    'url' => $link['url']
                ];
            }
        }
        $content['links'] = $links;

        // GUARDAR
        $footer->content = $content;
        $footer->styles = $styles;
        $footer->save();

        return redirect()->back()->with('success', 'Footer actualizado correctamente.');
    }
}
