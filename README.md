# sdk-php-bling
SDK PHP API Bling v3 (OAuth 2.0)
 
Propriedade da Mobile Stores, um projeto da Webflix.
 
Requer PHP >= 7.4 e Guzzle 7.
 
## Instalação
 
```bash
composer require mobilestores/sdk-php-bling
```
 
## Aplicativo no Bling
 
Crie o aplicativo na **Central de Extensões > Área do integrador** e cadastre o **link de redirecionamento** e os **escopos** necessários. O Bling usa sempre os valores cadastrados no aplicativo. Alterar os escopos revoga os usuários já autorizados.
 
## Fluxo OAuth (Authorization Code)
 
### 1. Redirecionar o usuário para autorizar
 
```php
$oauth = new \Bling\OAuth();
 
$oauth->setClientId('CLIENT_ID');
 
$state = $oauth->generateState();
 
$_SESSION['bling_state'] = $state;
 
header('Location: ' . $oauth->authorizationUrl($state));
```
 
### 2. Callback: trocar o `code` pelo token
 
O `code` expira em 30 segundos.
 
```php
$oauth->setClientId('CLIENT_ID')
      ->setClientSecret('CLIENT_SECRET');
 
$token = $oauth->exchangeCode($_GET['code']);
 
$token->access_token;
$token->refresh_token;
$token->expires_in;
$token->scope;
```
 
### 3. Renovar o token
 
O `refresh_token` vale 30 dias. Salve o novo `refresh_token` retornado a cada renovação.
 
```php
$renewed = $oauth->refreshToken($token->refresh_token);
```
 
### 4. Dados da empresa vinculada
 
```php
$company = new \Bling\Company();
$company->setToken($token->access_token);
$company->details();
```
 
## Recursos
 
Todos herdam de `BlingController` e usam `setToken()` antes das chamadas.
 
```php
$products = (new \Bling\Products())->setToken($accessToken);
 
$products->search(['pagina' => 1, 'limite' => 100]);
$products->details(123);
```
 
| Classe | Endpoint | Métodos |
|---|---|---|
| `Listings` | `anuncios` | `search`, `create`, `details`, `update`, `delete`, `publish`, `pause` |
| `ListingCategories` | `anuncios/categorias` | `search`, `details` |
| `PaymentBatches` | `borderos` | `details`, `delete` |
| `CustomFields` | `campos-customizados` | `modules`, `types`, `searchByModule`, `details`, `update`, `delete`, `create`, `updateStatus` |
| `StoreCategories` | `categorias/lojas` | `search`, `create`, `details`, `update`, `delete` |
| `ProductCategories` | `categorias/produtos` | `search`, `create`, `details`, `update`, `delete` |
| `IncomeExpenseCategories` | `categorias/receitas-despesas` | `search`, `create`, `deleteMany`, `details`, `update`, `delete` |
| `FinancialAccounts` | `contas-contabeis` | `search`, `details` |
| `Receivables` | `contas/receber` | `search`, `create`, `details`, `update`, `delete`, `settle`, `searchSlips`, `cancelSlips`, `attachments`, `addAttachment`, `deleteAttachment` |
| `Payables` | `contas/pagar` | `search`, `create`, `details`, `update`, `delete`, `settle`, `attachments`, `addAttachment`, `deleteAttachment` |
| `Contacts` | `contatos` | `search`, `create`, `deleteMany`, `details`, `update`, `updatePartial`, `delete`, `types`, `finalConsumer`, `updateStatus`, `updateStatusMany` |
| `ContactTypes` | `contatos/tipos` | `search` |
| `Contracts` | `contratos` | `search`, `create`, `details`, `update`, `delete` |
| `Warehouses` | `depositos` | `search`, `create`, `details`, `update` |
| `ProductBatches` | `produtos/lotes` | `search`, `createMany`, `deleteMany`, `details`, `update`, `searchBatchControlled`, `disableBatchControl`, `updateStatus` |
| `ProductBatchEntries` | `produtos/lotes/lancamentos` | `search`, `create`, `details`, `updateAttribute`, `balance`, `balanceByWarehouse`, `balanceSumByWarehouse`, `balanceSum` |
| `PaymentMethods` | `formas-pagamentos` | `search`, `create`, `details`, `update`, `delete`, `updateDefault`, `updateStatus` |
| `Homologation` | `homologacao/produtos` | `search`, `create`, `update`, `delete`, `updateStatus` |
| `PriceLists` | `listas-precos` | `search`, `details`, `products`, `productValues` |
| `Logistics` | `logisticas` | `search`, `create`, `details`, `update`, `delete` |
| `LogisticsServices` | `logisticas/servicos` | `search`, `create`, `details`, `update`, `updateStatus` |
| `LogisticsObjects` | `logisticas/objetos` | `create`, `details`, `update`, `delete` |
| `LogisticsLabels` | `logisticas/etiquetas` | `search` |
| `LogisticsShipments` | `logisticas/remessas` | `create`, `details`, `update`, `delete`, `searchByLogistics` |
| `OperationNatures` | `naturezas-operacoes` | `search`, `getTaxation` |
| `ConsumerInvoices` | `nfce` | `search`, `create`, `details`, `update`, `send`, `postAccounts`, `reverseAccounts`, `postStock`, `postStockToWarehouse`, `reverseStock` |
| `Invoices` | `nfe` | `search`, `create`, `deleteMany`, `details`, `update`, `send`, `postAccounts`, `reverseAccounts`, `postStock`, `postStockToWarehouse`, `reverseStock`, `byAccessKey` |
| `ServiceInvoices` | `nfse` | `search`, `create`, `details`, `delete`, `send`, `cancel`, `settings`, `updateSettings` |
| `Notifications` | `notificacoes` | `search`, `confirmRead`, `count` |
| `Proposals` | `propostas-comerciais` | `search`, `create`, `deleteMany`, `details`, `update`, `delete`, `updateStatus` |
| `PurchaseOrders` | `pedidos/compras` | `search`, `create`, `details`, `update`, `delete`, `updateStatus`, `postAccounts`, `reverseAccounts`, `postStock`, `reverseStock` |
| `Orders` | `pedidos/vendas` | `search`, `create`, `deleteMany`, `details`, `update`, `updatePartial`, `delete`, `updateStatus`, `postStockToWarehouse`, `postStock`, `reverseStock`, `postAccounts`, `reverseAccounts`, `generateInvoice`, `generateConsumerInvoice` |
| `ProductStructures` | `produtos/estruturas` | `details`, `update`, `addComponents`, `removeComponents`, `updateComponent`, `deleteMany` |
| `ProductSuppliers` | `produtos/fornecedores` | `search`, `create`, `details`, `update`, `delete`, `updatePartial` |
| `ProductStores` | `produtos/lojas` | `search`, `create`, `details`, `update`, `delete` |
| `Products` | `produtos` | `search`, `create`, `deleteMany`, `details`, `update`, `delete`, `updatePartial`, `updateStatus`, `updateStatusMany` |
| `ProductVariations` | `produtos/variacoes` | `search`, `generateCombinations`, `updateAttribute` |
| `StatusModules` | `situacoes/modulos` | `search`, `details`, `actions`, `transitions` |
| `Statuses` | `situacoes` | `create`, `details`, `update`, `delete` |
| `StatusTransitions` | `situacoes/transicoes` | `create`, `details`, `update`, `delete` |
| `Sellers` | `vendedores` | `search`, `details` |
| `SalesChannels` | `canais-venda` | `search`, `details`, `types` |
| `ProductionOrders` | `ordens-producao` | `search`, `create`, `details`, `update`, `delete`, `updateStatus`, `generateOnDemand` |
| `ServiceOrders` | `ordens/servico` | `search`, `create`, `details`, `update`, `delete`, `updateStatus` |
| `ProductGroups` | `grupos-produtos` | `search`, `create`, `deleteMany`, `details`, `update`, `delete` |
| `CashAccounts` | `caixas` | `search`, `create`, `details`, `update`, `delete` |
| `SharedDocuments` | `documentos-compartilhados` | `details` |
| `Stock` | `estoques` | `balances`, `balancesByWarehouse`, `launch`, `update` |
| `Company` | `empresas/me/dados-basicos` | `details` |
 
Convenções dos métodos gerados:
 
- `search(array $query = [])` e demais listagens recebem os filtros do Bling (`pagina`, `limite`, etc.).
- `create`, `update` e similares recebem o corpo como array (`array $data`).
- `deleteMany(array $query)` recebe os IDs na query, como o Bling espera.
- `addAttachment($id, array $options)` repassa as opções do Guzzle (por exemplo `multipart`), para envio de arquivos.
- Ações sem corpo (`send`, `postStock`, `generateInvoice`...) aceitam `array $data = []` opcional.
 
Fora do SDK: rotas de usuários (recuperação e redefinição de senha) e webhooks.
 
## Configuração do cliente HTTP
 
O array passado no construtor de qualquer recurso é mesclado com a configuração padrão (`base_uri`, `timeout`, headers) e repassado ao `GuzzleHttp\Client`. Qualquer opção do Guzzle pode ser usada.
 
```php
$products = new \Bling\Products([
    'timeout' => 60,
]);
```
 
### Limite de requisições
 
O Bling limita a 3 requisições por segundo. Use um middleware de rate limit no `handler`, por exemplo o [spatie/guzzle-rate-limiter-middleware](https://github.com/spatie/guzzle-rate-limiter-middleware):
 
```php
use GuzzleHttp\HandlerStack;
use Spatie\GuzzleRateLimiterMiddleware\RateLimiterMiddleware;
 
$stack = HandlerStack::create();
$stack->push(RateLimiterMiddleware::perSecond(2));
 
$products = new \Bling\Products(['handler' => $stack]);
$orders = new \Bling\Orders(['handler' => $stack]);
```
 
- Use `perSecond(2)`: o limitador conta por segundo cheio e pode deixar passar mais de 3 chamadas na virada do segundo.
- Compartilhe o mesmo `$stack` entre os recursos. Cada stack conta sozinho.
- O store padrão é em memória (por processo). Com vários workers ou requisições do PHP-FPM, implemente um `Store` com Redis ou cache para compartilhar o limite.
- O middleware não lança erro: ele espera (`sleep`) até poder enviar.
 
## Headers extras
 
Os métodos que aceitam `array $options` repassam as opções ao Guzzle. Headers vão dentro da chave `headers`. Header na raiz das opções não é enviado.
 
```php
$homologation->update($id, $data, [
    'headers' => [
        'x-bling-homologacao' => $homologationToken,
    ],
]);
```
 
O `Authorization` é adicionado pelo SDK e mesclado com os headers informados.
 
## Homologação
 
Os métodos de `Homologation` recebem `array $options` como último parâmetro (para o header `x-bling-homologacao`) e retornam status, headers e corpo da resposta:
 
```php
$homologation = (new \Bling\Homologation())->setToken($accessToken);
 
$response = $homologation->search();
 
$response['status'];                          // HTTP status code
$response['headers']['x-bling-homologacao'];  // array of values for the header
$response['body'];                            // decoded JSON
```
 
Os headers vêm como array (um header pode se repetir). Para pegar o valor, use o índice `[0]`.
 
## Token inválido
 
Registre um callback com `BlingController::onInvalidToken()`. Ele é chamado quando o Bling responde com `error.type` igual a `invalid_token`, recebendo a `BlingException` e a instância do recurso que fez a chamada.
 
```php
use Bling\Core\BlingController;
 
BlingController::onInvalidToken(function ($exception, $controller) {
    $oauth = (new \Bling\OAuth())
        ->setClientId('CLIENT_ID')
        ->setClientSecret('CLIENT_SECRET');
 
    $tokens = $oauth->refreshToken($storedRefreshToken);
    saveTokens($tokens); // persist the new refresh_token too
 
    $controller->retry($tokens->access_token);
});
```
 
- O handler é estático e vale para todos os recursos.
- Chamando `$controller->retry($token)` dentro do callback, o SDK troca o token e repete a mesma requisição. O retorno dela é devolvido normalmente a quem fez a chamada.
- Sem `retry()`, a `BlingException` é lançada após o callback.
- As repetições são limitadas por `BlingController::MAX_RETRIES` (3). Depois disso a exceção é lançada sem chamar o callback.
- Em uploads com stream (`addAttachment` com `resource`), a repetição pode enviar o corpo vazio, porque o stream já foi lido.
- `BlingController::onInvalidToken(null)` remove o handler.
 
## Métodos do OAuth
 
| Método | Descrição |
|---|---|
| `generateState()` | State aleatório por tentativa |
| `authorizationUrl($state)` | URL de autorização |
| `exchangeCode($code)` | `authorization_code` |
| `refreshToken($refreshToken)` | `refresh_token` |
 
## Exceções
 
Todas as falhas lançam `Bling\Exceptions\BlingException`.
 
```php
use Bling\Exceptions\BlingException;
 
try {
    $orders->create($data);
} catch (BlingException $e) {
    // handle the API error
}
```
 