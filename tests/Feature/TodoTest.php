<?php

namespace Tests\Feature;

use App\Models\Tugas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TodoTest extends TestCase
{
    /**
     * A basic feature test example.
     */

    public function test_user_melihat_tugas()
    {
        $daftarTugas = Tugas::factory(10)->create();

        $response = $this->get('/veraa');

        $response->assertOk();
        $response->assertSeeText('Ada 10 tugas');
        $response->assertSeeText($daftarTugas[0]->deskripsi);
    }
    
    public function test_user_membuat_tugas()
    {
        $response = $this->post('/veraa');

        $response->assertRedirect('/veraa');
        $this->assertDatabaseHas('tugas', ['deskripsi' => 'Belajar Laravel']);
    }
}
