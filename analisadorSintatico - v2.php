<?php
/***
 *  COMANDO -> ATR | DEC 
 *  ATR -> id atr EXP pv
 *  EXP -> id | const
 *  DEC -> tipo id pv
 */
class DescendenteRecursivo{
    private $cont = 0;
    public $lista_tokens = [];

    /**
     * Retorna o valor atual de $cont
     * @return int
     */
    function getCont():int {
        return $this->cont;
    }

    /**
     * Função validar o terminal esperado com a lista de tokens
     * @param mixed $token token esperado para validar na gramática
     * @return bool
     */
    function term($token):bool{
        if ($this->cont < count($this->lista_tokens) && $this->lista_tokens[$this->cont] == $token) {
            $this->cont++;
            return true;
        }
        return false;
    }

    /**
     * PROGRAMA -> COMANDO PROGRAMA 
     * @return bool
     */
    function programa(){
        echo "PROGRAMA -> COMANDO PROGRAMA \n";
        $anterior = $this->cont;
        if ($this->comando()){
            return $this->programa();
        } else {
            $this->cont = $anterior;
            return true;
        }
    }

    /**
     * COMANDO -> ATR | DEC | DEC_FUNC | ESCR | LER | IF 
     * @return bool
     */
    function comando(){
        echo "COMANDO -> ATR | DEC | DEC_FUNC | ESCR | LER | IF \n";
        $anterior = $this->cont;
        if ($this->atr())
            return true;
        else{
            $this->cont = $anterior;
            if ($this->dec())
                return true;
        }
        $this->cont = $anterior;
        if ($this->dec_func())
            return true;
        $this->cont = $anterior;
        if ($this->escr())
            return true;
        $this->cont = $anterior;
        if ($this->ler())
            return true;
        $this->cont = $anterior;
        return $this->if();
    }

    /**
     * ATR -> id atr EXP pv
     * @return bool
     */
    function atr(){
        echo "ATR -> id atr EXP pv\n";
        return $this->term("id") && $this->term("atr") && $this->expr() && $this->term("pv");
    }

    /**
     * EXP -> id | number | ( NUM_EXPR )
     * @return bool
     */
    function expe(){
        echo "EXP -> id | number | ( NUM_EXPR )\n";
        $anterior = $this->cont;
        if ( $this->exp1())
            return true;
        else{
            $this->cont = $anterior;
            if ( $this->exp2())
                return true;
        }
        $this->cont = $anterior;
        return $this->term("(") && $this->num_expr() && $this->term(")");
    }

    /**
     * EXP -> id 
     * @return bool
     */
    function exp1(){
        echo "EXP -> id \n";
        return $this->term("id");
    }

    /**
     * EXP -> number 
     * @return bool
     */
    function exp2(){
        echo "EXP -> number\n ";
        return $this->term("number");
    }

    /**
     * DEC -> tipo id pv
     * @return bool
     */
    function dec(){
        echo "DEC -> tipo id pv\n";
        return $this->tipo() && $this->term("id") && $this->term("pv");
    }

    /**
     * TIPO -> int | bool
     * @return bool
     */
    function tipo(){
        echo "TIPO -> int | bool\n";
        $anterior = $this->cont;
        if ($this->term("int"))
            return true;
        $this->cont = $anterior;
        return $this->term("bool");
    }

    /**
     * DEC_FUNC -> function tipo id ( PARAMS ) DECLARACAO end
     * @return bool
     */
    function dec_func(){
        echo "DEC_FUNC -> function tipo id ( PARAMS ) DECLARACAO end\n";
        return $this->term("function") && $this->tipo() && $this->term("id") && $this->term("(") && $this->params() && $this->term(")") && $this->declaracao() && $this->term("end");
    }

    /**
     * PARAMS -> tipo id OUTROS_PARAMS
     * @return bool
     */
    function params(){
        echo "PARAMS -> tipo id OUTROS_PARAMS\n";
        $anterior = $this->cont;
        if ($this->tipo() && $this->term("id") && $this->outros_params())
            return true;
        $this->cont = $anterior;
        return true;
    }

    /**
     * OUTROS_PARAMS -> , tipo id OUTROS_PARAMS
     * @return bool
     */
    function outros_params(){
        echo "OUTROS_PARAMS -> , tipo id OUTROS_PARAMS\n";
        $anterior = $this->cont;
        if ($this->term(",") && $this->tipo() && $this->term("id") && $this->outros_params())
            return true;
        $this->cont = $anterior;
        return true;
    }

    /**
     * DECLARACAO -> COMANDO DECLARACAO
     * @return bool
     */
    function declaracao(){
        echo "DECLARACAO -> COMANDO DECLARACAO\n";
        $anterior = $this->cont;
        if ($this->comando())
            return $this->declaracao();
        $this->cont = $anterior;
        return true;
    }

    /**
     * ESCR -> write ( EXPR ) pv
     * @return bool
     */
    function escr(){
        echo "ESCR -> write ( EXPR ) pv\n";
        return $this->term("write") && $this->term("(") && $this->expr() && $this->term(")") && $this->term("pv");
    }

    /**
     * LER -> read ( id ) pv
     * @return bool
     */
    function ler(){
        echo "LER -> read ( id ) pv\n";
        return $this->term("read") && $this->term("(") && $this->term("id") && $this->term(")") && $this->term("pv");
    }

    /**
     * IF -> if BOOL_EXP then DECLARACAO ELSE end pv
     * @return bool
     */
    function if(){
        echo "IF -> if BOOL_EXP then DECLARACAO ELSE end pv\n";
        return $this->term("if") && $this->bool() && $this->term("then") && $this->declaracao() && $this->else() && $this->term("end") && $this->term("pv");
    }

    /**
     * ELSE -> else DECLARACAO
     * @return bool
     */
    function else(){
        echo "ELSE -> else DECLARACAO\n";
        $anterior = $this->cont;
        if ($this->term("else") && $this->declaracao())
            return true;
        $this->cont = $anterior;
        return true;
    }

    /**
     * EXPR -> NUM_EXPR | BOOL_EXP
     * @return bool
     */
    function expr(){
        echo "EXPR -> NUM_EXPR | BOOL_EXP\n";
        $anterior = $this->cont;
        if ($this->num_expr())
            return true;
        $this->cont = $anterior;
        return $this->bool();
    }

    /**
     * NUM_EXPR -> SOMA_EXP
     * @return bool
     */
    function num_expr(){
        echo "NUM_EXPR -> SOMA_EXP\n";
        return $this->soma_exp();
    }

    /**
     * SOMA_EXP -> MULT SOMA
     * @return bool
     */
    function soma_exp(){
        echo "SOMA_EXP -> MULT SOMA\n";
        return $this->mult() && $this->soma();
    }

    /**
     * SOMA -> + MULT SOMA | - MULT SOMA
     * @return bool
     */
    function soma(){
        echo "SOMA -> + MULT SOMA | - MULT SOMA\n";
        $anterior = $this->cont;
        if ($this->term("+") && $this->mult() && $this->soma())
            return true;
        $this->cont = $anterior;
        if ($this->term("-") && $this->mult() && $this->soma())
            return true;
        $this->cont = $anterior;
        return true;
    }

    /**
     * MULT -> EXP MULT_OP
     * @return bool
     */
    function mult(){
        echo "MULT -> EXP MULT_OP\n";
        return $this->expe() && $this->mult_op();
    }

    /**
     * MULT_OP -> * EXP MULT_OP | / EXP MULT_OP
     * @return bool
     */
    function mult_op(){
        echo "MULT_OP -> * EXP MULT_OP | / EXP MULT_OP\n";
        $anterior = $this->cont;
        if ($this->term("*") && $this->expe() && $this->mult_op())
            return true;
        $this->cont = $anterior;
        if ($this->term("/") && $this->expe() && $this->mult_op())
            return true;
        $this->cont = $anterior;
        return true;
    }

    /**
     * BOOL_EXP -> COMP_EXPR | BOOL_TIPO
     * @return bool
     */
    function bool(){
        echo "BOOL_EXP -> COMP_EXPR | BOOL_TIPO\n";
        $anterior = $this->cont;
        if ($this->comp_expr())
            return true;
        $this->cont = $anterior;
        return $this->bool_tipo();
    }

    /**
     * COMP_EXPR -> NUM_EXPR COMP NUM_EXPR
     * @return bool
     */
    function comp_expr(){
        echo "COMP_EXPR -> NUM_EXPR COMP NUM_EXPR\n";
        return $this->num_expr() && $this->comp() && $this->num_expr();
    }

    /**
     * COMP -> == | < | >
     * @return bool
     */
    function comp(){
        echo "COMP -> == | < | >\n";
        $anterior = $this->cont;
        if ($this->term("=="))
            return true;
        $this->cont = $anterior;
        if ($this->term("<"))
            return true;
        $this->cont = $anterior;
        return $this->term(">");
    }

    /**
     * BOOL_TIPO -> true | false | id | ( BOOL_EXP )
     * @return bool
     */
    function bool_tipo(){
        echo "BOOL_TIPO -> true | false | id | ( BOOL_EXP )\n";
        $anterior = $this->cont;
        if ($this->term("true"))
            return true;
        $this->cont = $anterior;
        if ($this->term("false"))
            return true;
        $this->cont = $anterior;
        if ($this->term("id"))
            return true;
        $this->cont = $anterior;
        return $this->term("(") && $this->bool() && $this->term(")");
    }
}

$sintatico = new DescendenteRecursivo();
$sintatico->lista_tokens = ['id','atr','number','pv'];
if ($sintatico->programa() && $sintatico->getCont() == count($sintatico->lista_tokens))
    echo "linguagem aceita";
else
    echo "erro sintático";
?>