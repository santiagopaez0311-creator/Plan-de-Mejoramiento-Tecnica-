package com.example.planmejoraadso

import android.os.Bundle
import android.view.View
import android.widget.ArrayAdapter
import android.widget.Button
import android.widget.ListView
import android.widget.ProgressBar
import android.widget.TextView
import androidx.appcompat.app.AppCompatActivity
import org.json.JSONArray
import java.net.HttpURLConnection
import java.net.URL
import kotlin.concurrent.thread

class MainActivity : AppCompatActivity() {

    private lateinit var tvEstado: TextView
    private lateinit var progressBar: ProgressBar
    private lateinit var listView: ListView
    private lateinit var btnRecargar: Button

    private val apiUrl = "http://10.0.2.2/PLAN_MEJORA_ADSO/backend/api/aprendices.php"

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_main)

        val tvTitulo = findViewById<TextView>(R.id.tvTitulo)
        tvTitulo.text = "Plan de Mejora ADSO - Aprendices"

        tvEstado = findViewById(R.id.tvEstado)
        progressBar = findViewById(R.id.progressBar)
        listView = findViewById(R.id.listViewAprendices)
        btnRecargar = findViewById(R.id.btnRecargar)

        btnRecargar.setOnClickListener { cargarAprendices() }
        cargarAprendices()
    }

    private fun cargarAprendices() {
        runOnUiThread {
            progressBar.visibility = View.VISIBLE
            tvEstado.text = "Cargando aprendices..."
        }

        thread {
            try {
                val conn = URL(apiUrl).openConnection() as HttpURLConnection
                conn.requestMethod = "GET"
                conn.connectTimeout = 5000
                conn.readTimeout = 5000

                val responseCode = conn.responseCode
                val body = conn.inputStream.bufferedReader().use { it.readText() }
                conn.disconnect()

                if (responseCode == 200) {
                    val jsonArray = JSONArray(body)
                    val items = mutableListOf<String>()
                    for (i in 0 until jsonArray.length()) {
                        val obj = jsonArray.getJSONObject(i)
                        val nombre = obj.optString("nombre")
                        val doc = obj.optString("documento")
                        items.add("$nombre — Doc: $doc")
                    }

                    runOnUiThread {
                        progressBar.visibility = View.GONE
                        if (items.isEmpty()) {
                            tvEstado.text = "No hay aprendices registrados."
                            listView.adapter = null
                        } else {
                            tvEstado.text = "Registros cargados: ${items.size}"
                            listView.adapter = ArrayAdapter(
                                this,
                                android.R.layout.simple_list_item_1,
                                items
                            )
                        }
                    }
                } else {
                    mostrarError("Error HTTP: $responseCode")
                }
            } catch (e: Exception) {
                mostrarError("Error de conexión: ${e.localizedMessage ?: "sin red"}")
            }
        }
    }

    private fun mostrarError(mensaje: String) {
        runOnUiThread {
            progressBar.visibility = View.GONE
            tvEstado.text = mensaje
        }
    }
}
