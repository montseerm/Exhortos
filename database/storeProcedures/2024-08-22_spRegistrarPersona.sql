CREATE OR REPLACE PROCEDURE OPC.SP_INSERT_PERSONA(
    p_tipo_persona IN NUMBER, --(0 = F, 1 = M)
    p_primer_apellido IN persona.primer_apellido%TYPE,
    p_segundo_apellido IN persona.segundo_apellido%TYPE,
    p_nombre IN persona.nombre%TYPE,
    p_insert_control IN NUMBER, -- Parámetro de control para determinar en qué tabla insertar
    p_exhorto_nacional_id IN NUMBER -- Recibir id para = exhorto_nacional_id
) IS
    v_persona_id persona.id%TYPE;
    v_tipo_persona persona.tipo_persona%TYPE;

    c_actor CONSTANT NUMBER := 1;
    c_demandado CONSTANT NUMBER := 2;

BEGIN
    -- Modificamos la lógica para manejar el tipo de dato NUMBER
    IF p_tipo_persona = 1 THEN
        v_tipo_persona := 'M';
    ELSE
        v_tipo_persona := 'F';
    END IF;

    -- Obtener el nuevo ID desde la secuencia
    v_persona_id := seq_persona.NEXTVAL;

    -- Inserción en la tabla persona
    INSERT INTO persona (
        id, tipo_persona, primer_apellido, segundo_apellido, nombre, razon_social, 
        sys_ins_time, sys_ins_user, sys_ins_ubic, sys_upd_time, sys_upd_user, sys_upd_ubic
    ) VALUES (
        v_persona_id, 
        v_tipo_persona, 
        p_primer_apellido, 
        p_segundo_apellido, 
        p_nombre, 
        NULL,
        SYSTIMESTAMP, 
        '-', 
        '-', 
        SYSTIMESTAMP, 
        '-', 
        '-'  
    );

    -- Lógica de inserción adicional basada en el parámetro p_insert_control
    CASE p_insert_control
        WHEN c_actor THEN
            INSERT INTO actor_exhorto_nac (
                persona_id, exhorto_nacional_id
            ) VALUES (
                v_persona_id, p_exhorto_nacional_id -- Usamos el valor proporcionado para exhorto_nacional_id
            );
        WHEN c_demandado THEN
            INSERT INTO demandado_exhorto_nac (
                persona_id, exhorto_nacional_id
            ) VALUES (
                v_persona_id, p_exhorto_nacional_id -- Usamos el valor proporcionado para exhorto_nacional_id
            );
        ELSE
            -- Si se pasa un valor incorrecto en p_insert_control
            RAISE_APPLICATION_ERROR(-20002, 'El valor del parámetro de control no es válido.');
    END CASE;

EXCEPTION
    WHEN OTHERS THEN
        ROLLBACK;
        RAISE;
END SP_INSERT_PERSONA;
