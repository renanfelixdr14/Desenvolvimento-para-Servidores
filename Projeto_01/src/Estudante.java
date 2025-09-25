/**
 *
 * @author Renan Felix
 */
public class Estudante extends Pessoa {
    private String curso;
    public Estudante() {}

    public void Estudante(String nome, int idade, String curso) {
        super.Pessoa(nome, idade);
        this.curso = curso;
    }

    public String getCurso() {
        return curso;
    }

    public void setCurso(String curso) {
        this.curso = curso;
    }  
    @Override 
    public void apresentar() {
        System.out.println("Sou " + getNome() + ", tenho " + getIdade() + " anos e estudo " + curso + ".");
    }
    
    public void apresentar(String mensagemExtra) {
        System.out.println("Sou " + getNome() + ", estudo " + curso + ". " + mensagemExtra);
    }
}
