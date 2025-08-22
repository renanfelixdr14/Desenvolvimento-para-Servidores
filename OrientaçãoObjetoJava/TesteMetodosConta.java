package packageOrientacao;

/**
 *
 * @author Renan Felix
 */
public class TesteMetodosConta {

    public static void main(String[] args) {
        //referencia o objeto
        Conta c = new Conta();
        
        //chamando deposita()
        c.deposita(1000);
        c.imprimeExtrato();
        
        c.saca(100);
        c.imprimeExtrato();
        
        double saldoDisponivel = c.consultaSaldoDiponivel();
        System.out.println("Saldo disponivel: " + saldoDisponivel);
    }
    
}
