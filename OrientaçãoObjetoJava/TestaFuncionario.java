package packageOrientacao;
/**
 *
 * @author Renan Felix
 */
public class TestaFuncionario {

    public static void main(String[] args) {
        Funcionario f = new Funcionario();
        
        f.nome = "Amauri";
        f.salario = 10000.0;
        f.consultaFucionario();
        f.aumentaSalario(2000.0);
        
        System.out.println("Nome: " + f.nome);
        System.out.println("Salário: " + f.salario);
        
    }
    
}
