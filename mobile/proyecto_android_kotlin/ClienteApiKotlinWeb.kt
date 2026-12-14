data class Aprendiz(
    val nombre: String,
    val documento: String
)

fun parsearAprendices(jsonSimple: String): List<Aprendiz> {
    // Ejemplo rápido basado en la estructura devuelta por api/aprendices.php
    val resultado = mutableListOf<Aprendiz>()
    val regex = """"documento"\s*:\s*"([^"]+)"[^}]*"nombre"\s*:\s*"([^"]+)"""".toRegex()

    for (match in regex.findAll(jsonSimple)) {
        val doc = match.groupValues[1]
        val nombre = match.groupValues[2]
        resultado.add(Aprendiz(nombre = nombre, documento = doc))
    }
    return resultado
}

fun main() {
    val ejemploJson = """
        [
          {"id":1,"documento":"1001234567","nombre":"Laura Méndez","correo":"laura@email.com","programa":"ADSO","estado":"Activo"},
          {"id":2,"documento":"1002345678","nombre":"Carlos Pérez","correo":"carlos@email.com","programa":"ADSO","estado":"Activo"}
        ]
    """.trimIndent()

    val lista = parsearAprendices(ejemploJson)
    println("Plan de Mejora ADSO - Aprendices")
    if (lista.isEmpty()) {
        println("No hay aprendices para mostrar.")
    } else {
        lista.forEach { aprendiz ->
            println("- ${aprendiz.nombre} | Doc: ${aprendiz.documento}")
        }
    }
}