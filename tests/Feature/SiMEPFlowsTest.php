<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiMEPFlowsTest extends TestCase
{
    use DatabaseTransactions;

    public function test_plain_text_password_is_accepted_and_converted_to_hash(): void
    {
        $user = Usuario::query()->findOrFail(3);
        $user->forceFill(['password' => 'test2023'])->save();
        $user = $user->fresh();
        $originalPassword = $user->password;

        $response = $this->post('/login', [
            'username' => 'test',
            'password' => 'test2023',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertNotSame($originalPassword, $user->fresh()->password);
        $this->assertTrue(password_verify('test2023', $user->fresh()->password));
    }

    public function test_incorrect_password_is_rejected(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'test',
            'password' => 'incorrecta',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
    }

    public function test_dashboard_requires_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_user_is_redirected_away_from_login_form(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->get('/login')->assertRedirect('/dashboard');
    }

    public function test_assigned_user_can_view_project_details(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->get('/projects/1')
            ->assertOk()
            ->assertSee('Nueva estructura y funcionamiento organizacional');
    }

    public function test_user_cannot_view_unassigned_project(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->get('/projects/2')
            ->assertForbidden();
    }

    public function test_user_can_register_an_advance_for_multiple_activities_with_a_private_file(): void
    {
        Storage::fake('local');
        $before = DB::table('grados_avance')
            ->where('proyecto', 1)
            ->whereIn('actividad', [1, 2])
            ->count();

        $response = $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->post('/projects/1/advances', [
            'activity_ids' => [1, 2],
            'estado' => 'Finalizada',
            'inicio' => '2026-11-01',
            'fin' => '2026-11-30',
            'observaciones' => 'Prueba de migración',
            'fuente' => UploadedFile::fake()->create('verificacion.pdf', 10, 'application/pdf'),
        ]);

        $response->assertRedirect(route('projects.advances.index', 1));
        $this->assertSame(
            $before + 2,
            DB::table('grados_avance')
                ->where('proyecto', 1)
                ->whereIn('actividad', [1, 2])
                ->count()
        );

        $createdAdvance = DB::table('grados_avance')
            ->where('proyecto', 1)
            ->where('usuario', 3)
            ->where('observaciones', 'Prueba de migración')
            ->first();

        $this->assertNotNull($createdAdvance);
        Storage::disk('local')->assertExists('fuenteValidacion/1/'.$createdAdvance->fuenteValidacion);

        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->get(route('projects.advances.file', [1, $createdAdvance->id]))
            ->assertDownload();
    }

    public function test_no_realizada_advance_does_not_require_a_file_but_requires_justification(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->post('/projects/1/advances', [
            'activity_ids' => [1],
            'estado' => 'No realizada',
            'observaciones' => '',
        ])->assertSessionHasErrors('justificacion');

        $before = DB::table('grados_avance')->where('proyecto', 1)->where('actividad', 1)->count();

        $response = $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->post('/projects/1/advances', [
            'activity_ids' => [1],
            'estado' => 'No realizada',
            'observaciones' => '',
            'justificacion' => 'No fue posible realizarla.',
        ]);

        $response->assertRedirect(route('projects.advances.index', 1));
        $this->assertSame(
            $before + 1,
            DB::table('grados_avance')->where('proyecto', 1)->where('actividad', 1)->count()
        );
    }

    public function test_view_only_user_cannot_register_or_delete_advances(): void
    {
        $session = [
            'usuario_id' => 16,
            'tipo' => 6,
            'usuario' => 'user2',
        ];

        $this->withSession($session)
            ->get('/projects/1/advances/create')
            ->assertForbidden();

        $advance = DB::table('grados_avance')
            ->where('proyecto', 1)
            ->where('activo', 1)
            ->first(['id']);

        if ($advance !== null) {
            $this->withSession($session)
                ->post("/projects/1/advances/{$advance->id}/delete")
                ->assertForbidden();
        }
    }

    public function test_editor_can_soft_delete_an_advance_in_their_project(): void
    {
        $advance = DB::table('grados_avance')
            ->where('proyecto', 1)
            ->where('activo', 1)
            ->first(['id']);

        $this->assertNotNull($advance);

        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->post("/projects/1/advances/{$advance->id}/delete")
            ->assertRedirect(route('projects.advances.index', 1));

        $this->assertDatabaseHas('grados_avance', [
            'id' => $advance->id,
            'activo' => 0,
        ]);
    }

    public function test_report_page_is_available_for_an_accessible_project(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->get('/projects/1/report')
            ->assertOk()
            ->assertSee('Informe de avance de UEPEP');
    }

    public function test_missing_historical_attachment_is_shown_as_unavailable(): void
    {
        $this->withSession([
            'usuario_id' => 1,
            'tipo' => 1,
            'usuario' => 'admin',
        ])->get('/projects/41/advances')
            ->assertOk()
            ->assertSee('Archivo histórico no disponible');
    }

    public function test_editor_can_open_advance_form_and_history(): void
    {
        $session = [
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ];

        $this->withSession($session)
            ->get('/projects/1/advances/create')
            ->assertOk()
            ->assertSee('Cargar avances')
            ->assertSee('activity_ids[]')
            ->assertSee('js/advance-form.js');

        $this->withSession($session)
            ->get('/projects/1/advances/create?activity=1')
            ->assertOk()
            ->assertSee('value="1" checked', false);

        $this->withSession($session)
            ->get('/projects/1/advances')
            ->assertOk()
            ->assertSee('Cargas de avances realizadas');
    }

    public function test_advance_cannot_be_submitted_for_an_activity_outside_the_project(): void
    {
        $this->withSession([
            'usuario_id' => 3,
            'tipo' => 5,
            'usuario' => 'test',
        ])->post('/projects/1/advances', [
            'activity_ids' => [999999],
            'estado' => 'No realizada',
            'justificacion' => 'No corresponde.',
        ])->assertStatus(422);
    }
}
