
package packageOrientacao;

/**
 *
 * @author Renan Felix
 */
public class Funcionario {
    
    String nome;
    double salario;
    
    void aumentaSalario (double valor) {
        this.salario += valor;
    }
    
    void consultaFucionario () {
        System.out.println ("Nome: " + nome);
        System.out.println ("Salario: " + salario);
    } 
}
