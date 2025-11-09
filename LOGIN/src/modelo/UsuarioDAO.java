package modelo;

import modelo.Usuario;
import modelo.ConexionBD;

import java.sql.Connection;
import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;

public class UsuarioDAO {

    private static final String INSERT_USUARIO_SQL = 
            "INSERT INTO USUARIOS (identificacion, nombres, apellidos, email, password_hash) VALUES (?, ?, ?, ?, ?)";
    
    private static final String SELECT_EXISTE_SQL = 
            "SELECT COUNT(*) FROM USUARIOS WHERE email = ? OR identificacion = ?";

    /**
      @param usuario 
      @return 
     */

    public boolean registrarUsuario(Usuario usuario) throws SQLException {
        boolean filaInsertada = false;
        
        try (Connection conexion = ConexionBD.getConnection();
             PreparedStatement preparedStatement = conexion.prepareStatement(INSERT_USUARIO_SQL)) {

            preparedStatement.setString(1, usuario.getIdentificacion());
            preparedStatement.setString(2, usuario.getNombres());
            preparedStatement.setString(3, usuario.getApellidos());
            preparedStatement.setString(4, usuario.getEmail());
            preparedStatement.setString(5, usuario.getPasswordHash()); 

            filaInsertada = preparedStatement.executeUpdate() > 0;
            
        } catch (SQLException e) {
            System.err.println("Error al ejecutar INSERT en la BD: " + e.getMessage());
            throw e;
        }
        return filaInsertada;
    }
    
    /**
      @param email 
      @param id 
      @return
     */

    public boolean existeUsuario(String email, String id) throws SQLException {
        boolean existe = false;
        
        try (Connection conexion = ConexionBD.getConnection();
             PreparedStatement preparedStatement = conexion.prepareStatement(SELECT_EXISTE_SQL)) {
            
            preparedStatement.setString(1, email);
            preparedStatement.setString(2, id);
            
            try (ResultSet resultSet = preparedStatement.executeQuery()) {
                if (resultSet.next()) {
                    existe = resultSet.getInt(1) > 0;
                }
            }
            
        } catch (SQLException e) {
            System.err.println("Error al ejecutar SELECT en la BD: " + e.getMessage());
            throw e; 
        }
        return existe;
    }
}