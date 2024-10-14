<?php

namespace App\Http\Controllers\Tools;

use App\Exceptions\customException;
use PDO;
use Illuminate\Support\Facades\DB;

class StoreProcedure
{
    private $inParams = [];
    private $inParamsBlob = [];
    private $outParams = [];
    private $storeProcedureName = '';
    private $pdo = null;
    private $outValues = [];

    public function __construct($storeProcedureName)
    {
        $this->storeProcedureName = $storeProcedureName;
        $this->pdo = DB::connection('oracle')->getPdo();
    }

    public function addInParam($paramName, $paramValue)
    {
        $this->inParams[$paramName] = $paramValue;
    }

    public function addInParamBlob($paramName, $paramValue)
    {
        $this->inParamsBlob[$paramName] = $paramValue;
    }

    public function addOutParam($paramName)
    {
        $this->outParams[] = $paramName;
    }

    public function getOutParam($paramName)
    {
        return $this->outValues[$paramName] ?? null;
    }

    private function error($e)
    {
        return throw new customException(
            __('exceptions.storeProcedure', ['name' => $this->storeProcedureName]),
            500,
            $e->getMessage()
        );
    }

    /**
     * Crea la consulta SQL para ejecutar el stored procedure.
     *
     * @return string The SQL query.
     */
    private function createSqlQuery()
    {
        $params = array_merge(array_keys($this->inParams), array_keys($this->inParamsBlob), $this->outParams);
        $sql = "BEGIN " . $this->storeProcedureName . "(";
        $sql .= implode(', ', array_map(function ($param) {
            return ":$param";
        }, $params));
        $sql .= "); END;";

        return $sql;
    }

    /**
     * Ejecuta el stored procedure.
     *
     * @return array The output values of the stored procedure.
     */
    public function execute()
    {
        try {
            $sql = $this->createSqlQuery();
            $stmt = $this->pdo->prepare($sql);

            // Vinculación de parámetros de entrada
            foreach ($this->inParams as $param => $value) {
                $stmt->bindValue(":$param", $value);
            }

            // Vinculación de parámetros de entrada tipo BLOB
            foreach ($this->inParamsBlob as $param => $value) {
                $stmt->bindParam(":$param", $value, \PDO::PARAM_LOB);
            }

            // Vinculación de parámetros de salida
            foreach ($this->outParams as $param) {
                $this->outValues[$param] = null; // Inicializar la variable
                $stmt->bindParam(":$param", $this->outValues[$param], PDO::PARAM_STR | PDO::PARAM_INPUT_OUTPUT, 4000);
            }

            // Ejecutar el procedimiento almacenado
            $stmt->execute();

            return $this->outValues;
        } catch (\Exception $e) {
            $this->error($e);
        }
    }
}
