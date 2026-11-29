<?php

namespace Tests\Feature;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Verifica que la página principal responda correctamente.
     */
    public function test_welcome_page_renders(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Verifica que el login y health check respondan correctamente.
     */
    public function test_login_and_health_routes_render(): void
    {
        $this->get('/login')->assertStatus(200);
        $this->get('/up')->assertStatus(200);
    }

    /**
     * Verifica la integración básica de DomPDF y Laravel Excel en Laravel 13.
     */
    public function test_pdf_and_excel_facades_work(): void
    {
        $pdfOutput = Pdf::loadHTML('<h1>Prueba</h1>')->output();

        $this->assertStringStartsWith('%PDF-', $pdfOutput);
        $this->assertNotNull(Excel::getFacadeRoot());
    }
}
