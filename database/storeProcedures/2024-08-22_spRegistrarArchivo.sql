CREATE OR REPLACE PROCEDURE OPC.SP_INSERT_ARCHIVO(
    p_exhorto_nac_id IN NUMBER,
    p_nombre_archivo IN exhorto_adjunto.nombre_archivo%TYPE,
    p_tipo IN NUMBER, -- Recibe el valor 1, 2 o 3
    p_archivo IN BLOB DEFAULT NULL -- Parámetro opcional para el archivo
) IS
    v_id NUMBER;
    v_tipo_final VARCHAR2(3); -- Variable para almacenar el valor final de tipo
    v_archivo BLOB := EMPTY_BLOB(); -- Inicializar con BLOB vacío por defecto
    v_existe NUMBER := 0; -- Variable para verificar si existe el archivo
BEGIN
    -- Asignar el valor final para tipo basado en p_tipo
    CASE p_tipo
        WHEN 1 THEN
            v_tipo_final := 'OFI';
        WHEN 2 THEN
            v_tipo_final := 'ACU';
        WHEN 3 THEN
            v_tipo_final := 'ANE';
        ELSE
            -- Si se pasa un valor fuera de los esperados, se lanza un error
            RAISE_APPLICATION_ERROR(-20001, 'El valor de tipo debe ser 1, 2 o 3.');
    END CASE;

    -- Si se pasa un archivo, usarlo; caso contrario, usar EMPTY_BLOB()
    IF p_archivo IS NOT NULL THEN
        v_archivo := p_archivo;
    END IF;

    -- Validar si ya existe un archivo con el mismo nombre y exhorto_nac_id
    SELECT COUNT(1)
    INTO v_existe
    FROM exhorto_adjunto
    WHERE exhorto_nac_id = p_exhorto_nac_id
    AND nombre_archivo = p_nombre_archivo;

    IF v_existe > 0 THEN
        -- Si ya existe, solo actualizar el campo archivo
        UPDATE exhorto_adjunto
        SET archivo = v_archivo -- Actualizar solo el archivo con el BLOB proporcionado
        WHERE exhorto_nac_id = p_exhorto_nac_id
        AND nombre_archivo = p_nombre_archivo;
    ELSE
        -- Si no existe, insertar un nuevo registro
        SELECT seq_exhorto_adjunto.NEXTVAL INTO v_id FROM dual;

        INSERT INTO exhorto_adjunto (
            id, exhorto_nac_id, nombre_archivo, archivo, tipo, clase, origen, num_paginas, observaciones, estado, sys_ins_time, sys_ins_user
        ) VALUES (
            v_id, 
            p_exhorto_nac_id, 
            p_nombre_archivo, 
            v_archivo, -- Aquí se inserta el BLOB proporcionado o vacío
            v_tipo_final, 
            'C', -- Valor predeterminado para clase
            'E', -- Valor predeterminado para origen
            NULL, -- Valor predeterminado para num_paginas
            '', -- Valor predeterminado para observaciones
            1, -- Estado proporcionado
            SYSTIMESTAMP, 
            'EXH01' -- Valor predeterminado para sys_ins_user
        );
    END IF;

EXCEPTION
    WHEN OTHERS THEN
        -- Manejar cualquier error y hacer rollback
        ROLLBACK;
        RAISE;
END SP_INSERT_ARCHIVO;
/