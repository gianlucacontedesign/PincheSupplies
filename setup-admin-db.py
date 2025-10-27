#!/usr/bin/env python3
import sqlite3
import hashlib

def crear_tablas_admin():
    """Crear las tablas necesarias para el panel de admin"""
    
    conn = sqlite3.connect('/workspace/database.sqlite')
    cursor = conn.cursor()
    
    try:
        print("🔧 Creando tablas necesarias para el panel admin...")
        
        # Crear tabla productos
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS productos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                descripcion TEXT,
                precio DECIMAL(10,2) NOT NULL,
                precio_oferta DECIMAL(10,2),
                en_oferta INTEGER DEFAULT 0,
                categoria_id INTEGER,
                imagen TEXT,
                stock INTEGER DEFAULT 0,
                activo INTEGER DEFAULT 1,
                creado_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (categoria_id) REFERENCES categorias (id)
            )
        """)
        print("✅ Tabla productos creada/verificada")
        
        # Crear tabla usuarios (para el sitio público)
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS usuarios (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                password TEXT NOT NULL,
                rol TEXT DEFAULT 'user',
                activo INTEGER DEFAULT 1,
                creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        """)
        print("✅ Tabla usuarios creada/verificada")
        
        # Crear tabla usuarios_admin (para el panel de administración)
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS usuarios_admin (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                usuario TEXT UNIQUE NOT NULL,
                password_hash TEXT NOT NULL,
                nombre_completo TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                activo INTEGER DEFAULT 1,
                ultimo_acceso DATETIME,
                creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )
        """)
        print("✅ Tabla usuarios_admin creada/verificada")
        
        # Verificar si existe usuario admin
        cursor.execute("SELECT COUNT(*) FROM usuarios_admin WHERE usuario = 'admin'")
        admin_count = cursor.fetchone()[0]
        
        if admin_count == 0:
            # Crear hash de contraseña simple para 'password'
            # En PHP sería: password_hash('password', PASSWORD_DEFAULT)
            # Usamos un hash conocido de PHP para compatibilidad
            admin_password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'  # hash de 'password'
            
            cursor.execute("""
                INSERT INTO usuarios_admin (usuario, password_hash, nombre_completo, email) 
                VALUES (?, ?, ?, ?)
            """, ('admin', admin_password_hash, 'Administrador', 'admin@pinchesupplies.com'))
            print("✅ Usuario admin creado (usuario: admin, password: password)")
        else:
            print("✅ Usuario admin ya existe")
        
        # Insertar productos de ejemplo si no existen
        cursor.execute("SELECT COUNT(*) FROM productos")
        productos_count = cursor.fetchone()[0]
        
        if productos_count == 0:
            productos_ejemplo = [
                ('Máquina Rotativa Pro', 'Máquina profesional para todo tipo de tatuajes', 299.99, 1, 'maquina-rotativa-pro.jpg', 50, 1),
                ('Tinta Negra Kuro Sumi', 'Tinta premium de máxima calidad', 15.99, 12, 'tinta-negra-kuro.jpg', 50, 1),
                ('Agujas Liner 3RL', 'Pack de 50 agujas liner profesionales', 12.50, 14, 'agujas-liner-3rl.jpg', 50, 1),
                ('Cartuchos Cheyenne 5M1', 'Pack de 20 cartuchos magnum', 22.99, 17, 'cartuchos-cheyenne-5m1.jpg', 50, 1),
                ('Grip Ergonómico', 'Grip de aluminio ergonómico 25mm', 8.99, 20, 'grip-ergonomico.jpg', 50, 1),
                ('Crema Aftercare Premium', 'Crema para cuidado posterior del tatuaje', 13.50, 24, 'crema-aftercare.jpg', 50, 1)
            ]
            
            cursor.executemany("""
                INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen, stock, activo) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            """, productos_ejemplo)
            
            print(f"✅ {len(productos_ejemplo)} productos de ejemplo agregados")
        else:
            print("✅ Ya existen productos en la base de datos")
        
        conn.commit()
        
        # Mostrar estadísticas finales
        print("\n📊 Estadísticas de la base de datos:")
        
        tablas = ['categorias', 'productos', 'usuarios', 'usuarios_admin']
        for tabla in tablas:
            cursor.execute(f"SELECT COUNT(*) FROM {tabla}")
            count = cursor.fetchone()[0]
            print(f"- {tabla}: {count} registros")
        
        print("\n🎉 Base de datos completada exitosamente!")
        print("👤 Credenciales de admin: usuario: admin / password: password")
        
    except Exception as e:
        print(f"❌ Error: {e}")
        conn.rollback()
    finally:
        conn.close()

if __name__ == "__main__":
    crear_tablas_admin()