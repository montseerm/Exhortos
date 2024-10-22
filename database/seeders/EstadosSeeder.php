<?php

namespace Database\Seeders;

use App\Models\EstadoModel;
use Illuminate\Database\Seeder;

class EstadosSeeder extends Seeder
{
    private $estados = [
        'Aguascalientes' => [
            'registrar' => 'http://aguascalientes.registrar.aguascalientes.gob.mx',
            'archivo_exhorto' => 'http://aguascalientes.archivo_exhorto.aguascalientes.gob.mx',
            'consultar' => 'http://aguascalientes.consultar.aguascalientes.gob.mx',
        ],
        'Baja California' => [
            'registrar' => 'http://baja_california.registrar.baja_california.gob.mx',
            'archivo_exhorto' => 'http://baja_california.archivo_exhorto.baja_california.gob.mx',
            'consultar' => 'http://baja_california.consultar.baja_california.gob.mx',
        ],
        'Baja California Sur' => [
            'registrar' => 'http://baja_california_sur.registrar.baja_california_sur.gob.mx',
            'archivo_exhorto' => 'http://baja_california_sur.archivo_exhorto.baja_california_sur.gob.mx',
            'consultar' => 'http://baja_california_sur.consultar.baja_california_sur.gob.mx',
        ],
        'Campeche' => [
            'registrar' => 'http://campeche.registrar.campeche.gob.mx',
            'archivo_exhorto' => 'http://campeche.archivo_exhorto.campeche.gob.mx',
            'consultar' => 'http://campeche.consultar.campeche.gob.mx',
        ],
        'Chiapas' => [
            'registrar' => 'http://chiapas.registrar.chiapas.gob.mx',
            'archivo_exhorto' => 'http://chiapas.archivo_exhorto.chiapas.gob.mx',
            'consultar' => 'http://chiapas.consultar.chiapas.gob.mx',
        ],
        'Chihuahua' => [
            'registrar' => 'http://chihuahua.registrar.chihuahua.gob.mx',
            'archivo_exhorto' => 'http://chihuahua.archivo_exhorto.chihuahua.gob.mx',
            'consultar' => 'http://chihuahua.consultar.chihuahua.gob.mx',
        ],
        'Coahuila' => [
            'registrar' => 'http://coahuila.registrar.coahuila.gob.mx',
            'archivo_exhorto' => 'http://coahuila.archivo_exhorto.coahuila.gob.mx',
            'consultar' => 'http://coahuila.consultar.coahuila.gob.mx',
        ],
        'Colima' => [
            'registrar' => 'http://colima.registrar.colima.gob.mx',
            'archivo_exhorto' => 'http://colima.archivo_exhorto.colima.gob.mx',
            'consultar' => 'http://colima.consultar.colima.gob.mx',
        ],
        'Durango' => [
            'registrar' => 'http://durango.registrar.durango.gob.mx',
            'archivo_exhorto' => 'http://durango.archivo_exhorto.durango.gob.mx',
            'consultar' => 'http://durango.consultar.durango.gob.mx',
        ],
        'Guanajuato' => [
            'registrar' => 'http://guanajuato.registrar.guanajuato.gob.mx',
            'archivo_exhorto' => 'http://guanajuato.archivo_exhorto.guanajuato.gob.mx',
            'consultar' => 'http://guanajuato.consultar.guanajuato.gob.mx',
        ],
        'Guerrero' => [
            'registrar' => 'http://guerrero.registrar.guerrero.gob.mx',
            'archivo_exhorto' => 'http://guerrero.archivo_exhorto.guerrero.gob.mx',
            'consultar' => 'http://guerrero.consultar.guerrero.gob.mx',
        ],
        'Hidalgo' => [
            'registrar' => 'http://hidalgo.registrar.hidalgo.gob.mx',
            'archivo_exhorto' => 'http://hidalgo.archivo_exhorto.hidalgo.gob.mx',
            'consultar' => 'http://hidalgo.consultar.hidalgo.gob.mx',
        ],
        'Jalisco' => [
            'registrar' => 'http://jalisco.registrar.jalisco.gob.mx',
            'archivo_exhorto' => 'http://jalisco.archivo_exhorto.jalisco.gob.mx',
            'consultar' => 'http://jalisco.consultar.jalisco.gob.mx',
        ],
        'México' => [
            'registrar' => 'http://mexico.registrar.mexico.gob.mx',
            'archivo_exhorto' => 'http://mexico.archivo_exhorto.mexico.gob.mx',
            'consultar' => 'http://mexico.consultar.mexico.gob.mx',
        ],
        'Michoacán' => [
            'registrar' => 'http://michoacan.registrar.michoacan.gob.mx',
            'archivo_exhorto' => 'http://michoacan.archivo_exhorto.michoacan.gob.mx',
            'consultar' => 'http://michoacan.consultar.michoacan.gob.mx',
        ],
        'Morelos' => [
            'registrar' => 'http://morelos.registrar.morelos.gob.mx',
            'archivo_exhorto' => 'http://morelos.archivo_exhorto.morelos.gob.mx',
            'consultar' => 'http://morelos.consultar.morelos.gob.mx',
        ],
        'Nayarit' => [
            'registrar' => 'http://nayarit.registrar.nayarit.gob.mx',
            'archivo_exhorto' => 'http://nayarit.archivo_exhorto.nayarit.gob.mx',
            'consultar' => 'http://nayarit.consultar.nayarit.gob.mx',
        ],
        'Nuevo León' => [
            'registrar' => 'http://nuevo_leon.registrar.nuevo_leon.gob.mx',
            'archivo_exhorto' => 'http://nuevo_leon.archivo_exhorto.nuevo_leon.gob.mx',
            'consultar' => 'http://nuevo_leon.consultar.nuevo_leon.gob.mx',
        ],
        'Oaxaca' => [
            'registrar' => 'http://oaxaca.registrar.oaxaca.gob.mx',
            'archivo_exhorto' => 'http://oaxaca.archivo_exhorto.oaxaca.gob.mx',
            'consultar' => 'http://oaxaca.consultar.oaxaca.gob.mx',
        ],
        'Puebla' => [
            'registrar' => 'http://puebla.registrar.puebla.gob.mx',
            'archivo_exhorto' => 'http://puebla.archivo_exhorto.puebla.gob.mx',
            'consultar' => 'http://puebla.consultar.puebla.gob.mx',
        ],
        'Querétaro' => [
            'registrar' => 'http://queretaro.registrar.queretaro.gob.mx',
            'archivo_exhorto' => 'http://queretaro.archivo_exhorto.queretaro.gob.mx',
            'consultar' => 'http://queretaro.consultar.queretaro.gob.mx',
        ],
        'Quintana Roo' => [
            'registrar' => 'http://quintana_roo.registrar.quintana_roo.gob.mx',
            'archivo_exhorto' => 'http://quintana_roo.archivo_exhorto.quintana_roo.gob.mx',
            'consultar' => 'http://quintana_roo.consultar.quintana_roo.gob.mx',
        ],
        'San Luis Potosí' => [
            'registrar' => 'http://san_luis_potosi.registrar.san_luis_potosi.gob.mx',
            'archivo_exhorto' => 'http://san_luis_potosi.archivo_exhorto.san_luis_potosi.gob.mx',
            'consultar' => 'http://san_luis_potosi.consultar.san_luis_potosi.gob.mx',
        ],
        'Sinaloa' => [
            'registrar' => 'http://sinaloa.registrar.sinaloa.gob.mx',
            'archivo_exhorto' => 'http://sinaloa.archivo_exhorto.sinaloa.gob.mx',
            'consultar' => 'http://sinaloa.consultar.sinaloa.gob.mx',
        ],
        'Sonora' => [
            'registrar' => 'http://sonora.registrar.sonora.gob.mx',
            'archivo_exhorto' => 'http://sonora.archivo_exhorto.sonora.gob.mx',
            'consultar' => 'http://sonora.consultar.sonora.gob.mx',
        ],
        'Tabasco' => [
            'registrar' => 'http://tabasco.registrar.tabasco.gob.mx',
            'archivo_exhorto' => 'http://tabasco.archivo_exhorto.tabasco.gob.mx',
            'consultar' => 'http://tabasco.consultar.tabasco.gob.mx',
        ],
        'Tamaulipas' => [
            'registrar' => 'http://tamaulipas.registrar.tamaulipas.gob.mx',
            'archivo_exhorto' => 'http://tamaulipas.archivo_exhorto.tamaulipas.gob.mx',
            'consultar' => 'http://tamaulipas.consultar.tamaulipas.gob.mx',
        ],
        'Tlaxcala' => [
            'registrar' => 'http://tlaxcala.registrar.tlaxcala.gob.mx',
            'archivo_exhorto' => 'http://tlaxcala.archivo_exhorto.tlaxcala.gob.mx',
            'consultar' => 'http://tlaxcala.consultar.tlaxcala.gob.mx',
        ],
        'Veracruz' => [
            'registrar' => 'http://veracruz.registrar.veracruz.gob.mx',
            'archivo_exhorto' => 'http://veracruz.archivo_exhorto.veracruz.gob.mx',
            'consultar' => 'http://veracruz.consultar.veracruz.gob.mx',
        ],
        'Yucatán' => [
            'registrar' => 'http://yucatan.registrar.yucatan.gob.mx',
            'archivo_exhorto' => 'http://yucatan.archivo_exhorto.yucatan.gob.mx',
            'consultar' => 'http://yucatan.consultar.yucatan.gob.mx',
        ],
        'Zacatecas' => [
            'registrar' => 'http://zacatecas.registrar.zacatecas.gob.mx',
            'archivo_exhorto' => 'http://zacatecas.archivo_exhorto.zacatecas.gob.mx',
            'consultar' => 'http://zacatecas.consultar.zacatecas.gob.mx',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->estados as $estado => $urls) {
            EstadoModel::create([
                'name' => $estado,
                'token' => bin2hex(random_bytes(32)),
                'urls' => $urls,
            ]);
        }
    }
}
