<?php
/**
 * Atividade: Integrais por Partes em PHP
 * 
 * Fórmula: ∫u dv = uv - ∫v du
 * 
 * Este script resolve integrais por partes mostrando o passo a passo
 * e permite que o usuário insira sua própria função.
 */

echo "=====================================================\n";
echo "       CALCULADORA DE INTEGRAIS POR PARTES          \n";
echo "=====================================================\n";
echo "Fórmula: ∫u dv = uv - ∫v du\n\n";

// ============================================================
// INTEGRAL 1: ∫x cos(x) dx
// ============================================================
function integral1_xcosx() {
    echo "-----------------------------------------------------\n";
    echo "INTEGRAL 1: ∫x cos(x) dx\n";
    echo "-----------------------------------------------------\n\n";
    
    echo "RESOLUÇÃO MANUAL (Passo a Passo):\n\n";
    
    echo "Passo 1: Escolher u e dv\n";
    echo "   u = x          →  du = dx\n";
    echo "   dv = cos(x)dx  →  v = sen(x)\n\n";
    
    echo "Passo 2: Aplicar a fórmula ∫u dv = uv - ∫v du\n";
    echo "   ∫x cos(x) dx = x·sen(x) - ∫sen(x) dx\n\n";
    
    echo "Passo 3: Resolver a integral restante\n";
    echo "   ∫sen(x) dx = -cos(x)\n\n";
    
    echo "Passo 4: Substituir e simplificar\n";
    echo "   ∫x cos(x) dx = x·sen(x) - (-cos(x)) + C\n";
    echo "   ∫x cos(x) dx = x·sen(x) + cos(x) + C\n\n";
    
    echo "RESULTADO FINAL: x·sen(x) + cos(x) + C\n\n";
    
    // Verificação numérica
    echo "VERIFICAÇÃO NUMÉRICA (x = π/2):\n";
    $x = M_PI / 2;
    $resultado = $x * sin($x) + cos($x);
    echo "   f(π/2) = (π/2)·sen(π/2) + cos(π/2) = " . round($resultado, 4) . "\n\n";
}

// ============================================================
// INTEGRAL 2: ∫x²eˣ dx
// ============================================================
function integral2_x2ex() {
    echo "-----------------------------------------------------\n";
    echo "INTEGRAL 2: ∫x²eˣ dx\n";
    echo "-----------------------------------------------------\n\n";
    
    echo "RESOLUÇÃO MANUAL (Passo a Passo):\n\n";
    
    echo "Esta integral requer DUAS aplicações de integração por partes.\n\n";
    
    echo "=== PRIMEIRA APLICAÇÃO ===\n";
    echo "Passo 1: Escolher u e dv\n";
    echo "   u = x²        →  du = 2x dx\n";
    echo "   dv = eˣ dx    →  v = eˣ\n\n";
    
    echo "Passo 2: Aplicar a fórmula\n";
    echo "   ∫x²eˣ dx = x²·eˣ - ∫eˣ·2x dx\n";
    echo "   ∫x²eˣ dx = x²·eˣ - 2∫x·eˣ dx\n\n";
    
    echo "=== SEGUNDA APLICAÇÃO (para ∫x·eˣ dx) ===\n";
    echo "Passo 3: Escolher u e dv novamente\n";
    echo "   u = x         →  du = dx\n";
    echo "   dv = eˣ dx    →  v = eˣ\n\n";
    
    echo "Passo 4: Aplicar a fórmula\n";
    echo "   ∫x·eˣ dx = x·eˣ - ∫eˣ dx\n";
    echo "   ∫x·eˣ dx = x·eˣ - eˣ\n\n";
    
    echo "Passo 5: Substituir na equação original\n";
    echo "   ∫x²eˣ dx = x²·eˣ - 2(x·eˣ - eˣ)\n";
    echo "   ∫x²eˣ dx = x²·eˣ - 2x·eˣ + 2eˣ\n";
    echo "   ∫x²eˣ dx = eˣ(x² - 2x + 2) + C\n\n";
    
    echo "RESULTADO FINAL: eˣ(x² - 2x + 2) + C\n\n";
    
    // Verificação numérica
    echo "VERIFICAÇÃO NUMÉRICA (x = 1):\n";
    $x = 1;
    $resultado = exp($x) * ($x*$x - 2*$x + 2);
    echo "   f(1) = e¹(1 - 2 + 2) = e = " . round($resultado, 4) . "\n\n";
}

// ============================================================
// INTEGRAL 3: ∫ln(x²)·2 dx = 2∫ln(x²) dx
// ============================================================
function integral3_lnx2() {
    echo "-----------------------------------------------------\n";
    echo "INTEGRAL 3: ∫ln(x²)·2 dx = 2∫ln(x²) dx\n";
    echo "-----------------------------------------------------\n\n";
    
    echo "RESOLUÇÃO MANUAL (Passo a Passo):\n\n";
    
    echo "Passo 1: Simplificar usando propriedade de logaritmos\n";
    echo "   ln(x²) = 2·ln(x)\n";
    echo "   Então: 2∫ln(x²) dx = 2∫2·ln(x) dx = 4∫ln(x) dx\n\n";
    
    echo "Passo 2: Resolver ∫ln(x) dx por partes\n";
    echo "   u = ln(x)     →  du = (1/x) dx\n";
    echo "   dv = dx       →  v = x\n\n";
    
    echo "Passo 3: Aplicar a fórmula\n";
    echo "   ∫ln(x) dx = x·ln(x) - ∫x·(1/x) dx\n";
    echo "   ∫ln(x) dx = x·ln(x) - ∫1 dx\n";
    echo "   ∫ln(x) dx = x·ln(x) - x\n\n";
    
    echo "Passo 4: Multiplicar por 4\n";
    echo "   4∫ln(x) dx = 4(x·ln(x) - x)\n";
    echo "   4∫ln(x) dx = 4x·ln(x) - 4x + C\n";
    echo "   4∫ln(x) dx = 4x(ln(x) - 1) + C\n\n";
    
    echo "RESULTADO FINAL: 4x(ln(x) - 1) + C  ou  4x·ln(x) - 4x + C\n\n";
    
    // Verificação numérica
    echo "VERIFICAÇÃO NUMÉRICA (x = e):\n";
    $x = M_E;
    $resultado = 4 * $x * (log($x) - 1);
    echo "   f(e) = 4e(ln(e) - 1) = 4e(1 - 1) = " . round($resultado, 4) . "\n\n";
}

// ============================================================
// FUNÇÃO PARA ENTRADA DO USUÁRIO
// ============================================================
function integralPersonalizada() {
    echo "=====================================================\n";
    echo "       INTEGRAL PERSONALIZADA POR PARTES            \n";
    echo "=====================================================\n\n";
    
    echo "Funções disponíveis para u:\n";
    echo "  1. x\n";
    echo "  2. x²\n";
    echo "  3. x³\n";
    echo "  4. ln(x)\n\n";
    
    echo "Funções disponíveis para dv:\n";
    echo "  1. cos(x)dx\n";
    echo "  2. sen(x)dx\n";
    echo "  3. eˣdx\n";
    echo "  4. dx\n\n";
    
    echo "Digite o número da função u (1-4): ";
    $u_escolha = trim(fgets(STDIN));
    
    echo "Digite o número da função dv (1-4): ";
    $dv_escolha = trim(fgets(STDIN));
    
    // Definir u e suas derivadas
    $u_funcoes = [
        '1' => ['nome' => 'x', 'du' => 'dx', 'du_nome' => '1'],
        '2' => ['nome' => 'x²', 'du' => '2x dx', 'du_nome' => '2x'],
        '3' => ['nome' => 'x³', 'du' => '3x² dx', 'du_nome' => '3x²'],
        '4' => ['nome' => 'ln(x)', 'du' => '(1/x) dx', 'du_nome' => '1/x']
    ];
    
    // Definir dv e suas integrais
    $dv_funcoes = [
        '1' => ['nome' => 'cos(x)dx', 'v' => 'sen(x)'],
        '2' => ['nome' => 'sen(x)dx', 'v' => '-cos(x)'],
        '3' => ['nome' => 'eˣdx', 'v' => 'eˣ'],
        '4' => ['nome' => 'dx', 'v' => 'x']
    ];
    
    if (!isset($u_funcoes[$u_escolha]) || !isset($dv_funcoes[$dv_escolha])) {
        echo "Opção inválida!\n";
        return;
    }
    
    $u = $u_funcoes[$u_escolha];
    $dv = $dv_funcoes[$dv_escolha];
    
    echo "\n-----------------------------------------------------\n";
    echo "RESOLUÇÃO: ∫{$u['nome']}·{$dv['nome']}\n";
    echo "-----------------------------------------------------\n\n";
    
    echo "Passo 1: Identificar u e dv\n";
    echo "   u = {$u['nome']}        →  du = {$u['du']}\n";
    echo "   dv = {$dv['nome']}      →  v = {$dv['v']}\n\n";
    
    echo "Passo 2: Aplicar a fórmula ∫u dv = uv - ∫v du\n";
    echo "   ∫{$u['nome']}·{$dv['nome']} = {$u['nome']}·{$dv['v']} - ∫{$dv['v']}·{$u['du_nome']} dx\n\n";
    
    echo "Passo 3: A integral restante é:\n";
    echo "   ∫{$dv['v']}·{$u['du_nome']} dx\n\n";
    
    echo "RESULTADO PARCIAL: {$u['nome']}·{$dv['v']} - ∫{$dv['v']}·{$u['du_nome']} dx + C\n\n";
    
    // Casos específicos com soluções completas
    resolverCasoEspecifico($u_escolha, $dv_escolha, $u, $dv);
}

function resolverCasoEspecifico($u_escolha, $dv_escolha, $u, $dv) {
    // Alguns casos específicos com soluções completas
    
    if ($u_escolha == '1' && $dv_escolha == '1') {
        // ∫x cos(x) dx
        echo "SOLUÇÃO COMPLETA:\n";
        echo "   ∫x·cos(x)dx = x·sen(x) - ∫sen(x)·1 dx\n";
        echo "   = x·sen(x) + cos(x) + C\n";
    } 
    elseif ($u_escolha == '1' && $dv_escolha == '2') {
        // ∫x sen(x) dx
        echo "SOLUÇÃO COMPLETA:\n";
        echo "   ∫x·sen(x)dx = x·(-cos(x)) - ∫(-cos(x))·1 dx\n";
        echo "   = -x·cos(x) + ∫cos(x) dx\n";
        echo "   = -x·cos(x) + sen(x) + C\n";
    }
    elseif ($u_escolha == '1' && $dv_escolha == '3') {
        // ∫x eˣ dx
        echo "SOLUÇÃO COMPLETA:\n";
        echo "   ∫x·eˣdx = x·eˣ - ∫eˣ·1 dx\n";
        echo "   = x·eˣ - eˣ + C\n";
        echo "   = eˣ(x - 1) + C\n";
    }
    elseif ($u_escolha == '4' && $dv_escolha == '4') {
        // ∫ln(x) dx
        echo "SOLUÇÃO COMPLETA:\n";
        echo "   ∫ln(x)·dx = ln(x)·x - ∫x·(1/x) dx\n";
        echo "   = x·ln(x) - ∫1 dx\n";
        echo "   = x·ln(x) - x + C\n";
        echo "   = x(ln(x) - 1) + C\n";
    }
    elseif ($u_escolha == '2' && $dv_escolha == '3') {
        // ∫x² eˣ dx
        echo "SOLUÇÃO COMPLETA (requer duas aplicações):\n";
        echo "   ∫x²·eˣdx = x²·eˣ - 2∫x·eˣ dx\n";
        echo "   = x²·eˣ - 2(x·eˣ - eˣ)\n";
        echo "   = eˣ(x² - 2x + 2) + C\n";
    }
    else {
        echo "Para esta combinação, você precisa resolver a integral restante manualmente.\n";
    }
}

// ============================================================
// MENU PRINCIPAL
// ============================================================
function menuPrincipal() {
    while (true) {
        echo "\n=====================================================\n";
        echo "                    MENU PRINCIPAL                   \n";
        echo "=====================================================\n";
        echo "1. Resolver ∫x cos(x) dx\n";
        echo "2. Resolver ∫x²eˣ dx\n";
        echo "3. Resolver ∫ln(x²)·2 dx\n";
        echo "4. Resolver TODAS as integrais acima\n";
        echo "5. Criar integral personalizada\n";
        echo "6. Sair\n";
        echo "-----------------------------------------------------\n";
        echo "Digite sua opção (1-6): ";
        
        $opcao = trim(fgets(STDIN));
        
        echo "\n";
        
        switch ($opcao) {
            case '1':
                integral1_xcosx();
                break;
            case '2':
                integral2_x2ex();
                break;
            case '3':
                integral3_lnx2();
                break;
            case '4':
                integral1_xcosx();
                integral2_x2ex();
                integral3_lnx2();
                break;
            case '5':
                integralPersonalizada();
                break;
            case '6':
                echo "Obrigado por usar a Calculadora de Integrais!\n";
                exit(0);
            default:
                echo "Opção inválida! Tente novamente.\n";
        }
        
        echo "\nPressione ENTER para continuar...";
        fgets(STDIN);
    }
}

// Executar o programa
menuPrincipal();

?>
