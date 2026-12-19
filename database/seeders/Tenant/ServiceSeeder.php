<?php

namespace Database\Seeders\Tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        if (tenant() === null) {
            throw new \LogicException('Este seeder requiere un tenant activo.');
        }

        // Mantener IDs y clasificación. Los importes y tramos particulares no se replican.
        // Los servicios que traían precios quedan no vigentes hasta su configuración.
        $services = [
            ['id' => '1','name' => 'CARGO FIJO','taxe_id' => '2','typeservice_id' => '1','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'BASICOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '2','name' => 'TRAMO 1 (1 a 15 METROS CUBICOS]','taxe_id' => '2','typeservice_id' => '1','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'BASICOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => '1','valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '3','name' => 'TRAMO 2 (16 a 25 METROS CUBICOS]','taxe_id' => '2','typeservice_id' => '1','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'BASICOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => '1','valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '4','name' => 'TRAMO 3 (26 a 30 METROS CUBICOS]','taxe_id' => '2','typeservice_id' => '1','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'BASICOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => '1','valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '5','name' => 'TRAMO 4 (31 A 40 METROS CUBICOS]','taxe_id' => '2','typeservice_id' => '1','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'BASICOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => '1','valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '6','name' => 'INSTALACION MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '7','name' => 'CORTE Y REPOSICION','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '8','name' => 'ABONO MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '9','name' => 'CONVENIO','taxe_id' => '2','typeservice_id' => '4','servicestate_id' => '1','estado_servicio' => 'VIGENTE','tipo_servicio' => 'SUBSIDIO','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '10','name' => 'DESCUENTO','taxe_id' => '2','typeservice_id' => '4','servicestate_id' => '1','estado_servicio' => 'VIGENTE','tipo_servicio' => 'SUBSIDIO','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '11','name' => 'SUBSIDIO','taxe_id' => '2','typeservice_id' => '4','servicestate_id' => '1','estado_servicio' => 'VIGENTE','tipo_servicio' => 'SUBSIDIO','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '12','name' => 'CONSUMO','taxe_id' => '2','typeservice_id' => '4','servicestate_id' => '1','estado_servicio' => 'VIGENTE','tipo_servicio' => 'SUBSIDIO','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '13','name' => 'TEXTO LIBRE','taxe_id' => '2','typeservice_id' => '3','servicestate_id' => '1','estado_servicio' => 'VIGENTE','tipo_servicio' => 'PROVEEDORES','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '14','name' => 'ABONO  MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '15','name' => 'TRASLADO MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '16','name' => 'TRASLADO MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '17','name' => 'INSTALACION DE MEDIDOR CON CRUCE DE CALLE','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '18','name' => 'MULTA POR HURTO DE AGUA POTABLE','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '19','name' => 'CORTE SUMINISTRO','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '20','name' => 'REPOSICION SUMINISTRO','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '21','name' => 'MULTA INASISTENCIA REUNION','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '22','name' => 'CAMBIO MEDIDOR Y REPARACION','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '23','name' => 'REPARACION MEDIDORES','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '24','name' => 'INSTALACION DE MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '25','name' => 'DIFERENCIA CONSUMO','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
            ['id' => '26','name' => 'ABONO  MEDIDOR','taxe_id' => '2','typeservice_id' => '2','servicestate_id' => '1','estado_servicio' => 'NO VIGENTE','tipo_servicio' => 'SERVICIOS','tramo_inicial' => null,'tramo_final' => null,'es_tramo' => NULL,'valor' => null,'iva' => null,'total' => null,'created_at' => now(),'updated_at' => now()],
        ];

        DB::transaction(function () use ($services): void {
            $existingIds = DB::table('services')
                ->whereIn('id', array_column($services, 'id'))
                ->pluck('id')
                ->all();

            $missing = array_values(array_filter(
                $services,
                fn (array $service): bool => ! in_array($service['id'], $existingIds)
            ));

            if ($missing !== []) {
                DB::table('services')->insert($missing);
            }
        });
    }
}
