/**
 *
 * @author Renan Felix
 */
public class Teste {

    public static void main(String[] args) {
        Pessoa p = new Pessoa();
        Estudante e = new Estudante();
        
        p.Pessoa("Carlos", 100);
        p.apresentar();
        e.Estudante("Teresa", 40, "sistemas");
        e.apresentar();
        e.apresentar("Estou animada com meu curso!"); // Sobrecarga }
    }
    
}
