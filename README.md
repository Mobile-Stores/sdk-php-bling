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

## Métodos do OAuth

| Método | Descrição |
|---|---|
| `generateState()` | State aleatório por tentativa |
| `authorizationUrl($state)` | URL de autorização |
| `exchangeCode($code)` | `authorization_code` |
| `refreshToken($refreshToken)` | `refresh_token` |

## Exceções

Todas as falhas lançam `Bling\Exceptions\BlingException`.
