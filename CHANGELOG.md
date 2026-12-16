# Changelog

## 0.1.4 — 2026-12-16

### Added
- `FiatService::getCardLimit(...)`
- `FiatService::listCard(...)`

## 0.1.3 — 2026-12-03

### Added
- `InstitutionService::queryConnectionLimit(...)` to query institutional connection limits.
- `SpotMarginService::getTradeAutoRepay(...)` and `SpotMarginService::setTradeAutoRepay(...)` to read and update spot margin auto-repayment settings.

## 0.1.2 — 2026-10-28

### Fixed
- Allow public margin token conversion queries without credentials while retaining authenticated OTC data and live credential updates.

### Added
- `AlphaService::getLpOrderList(...)`
- `AlphaService::getLpPayTokenList(...)`
- `AlphaService::getLpPayTokenPrice(...)`
- `AlphaService::getLpPoolInfo(...)`
- `AlphaService::getLpPoolList(...)`
- `AlphaService::getLpPositionList(...)`
- `AlphaService::executeLpRedeem(...)`
- `AlphaService::executeLpStake(...)`
- `AlphaService::executePredictionBuy(...)`
- `AlphaService::getPredictionEngineStatus(...)`
- `AlphaService::getPredictionEventDetail(...)`
- `AlphaService::getPredictionOrderBook(...)`
- `AlphaService::getPredictionOrderEstimate(...)`
- `AlphaService::getPredictionOrderList(...)`
- `AlphaService::getPredictionPayTokenList(...)`
- `AlphaService::getPredictionPortfolioSummary(...)`
- `AlphaService::getPredictionPositionHistory(...)`
- `AlphaService::getPredictionPositionList(...)`
- `AlphaService::getPredictionPriceHistory(...)`
- `AlphaService::executePredictionSell(...)`
- `AlphaService::getPredictionSideMarketList(...)`
- `AlphaService::getPredictionGroupStageDetail(...)`
- `AlphaService::getPredictionMatchList(...)`
- `AlphaService::getPredictionTimelineStages(...)`
- `AlphaService::getPredictionTokenPrice(...)`
- `AlphaService::getAssetDetail(...)`
- `AlphaService::getAssetList(...)`
- `AlphaService::getBizTokenDetails(...)`
- `AlphaService::getBizTokenList(...)`
- `AlphaService::getBizTokenPriceList(...)`
- `AlphaService::getOrderList(...)`
- `AlphaService::getPayTokenList(...)`
- `AlphaService::executePurchase(...)`
- `AlphaService::getTradeQuote(...)`
- `AlphaService::executeRedeem(...)`
- `EventService::getEcOrderHistory(...)`
- `EventService::getEcActiveOrders(...)`
- `EventService::getEcPositionInfo(...)`
- `EventService::getEcSettlements(...)`
- `EventService::getEcTradeHistory(...)`
- `TaxService::batchCreateTaxReports(...)`
- `TaxService::batchQueryTaxReports(...)`
- `FiatService::queryBalance(...)`
- `FiatService::queryCoinList(...)`
- `FiatService::queryTradeHistory(...)`
- `FiatService::applyQuote(...)`
- `FiatService::getReferencePrice(...)`
- `FiatService::confirmQuote(...)`
- `FiatService::queryTrade(...)`
- `LendingService::insLoanAssociationUid(...)`
- `LendingService::insLoanCoinDeltaAmount(...)`
- `LendingService::insLoanDelayLiqStatus(...)`
- `LendingService::insLoanEnsureTokensConvert(...)`
- `LendingService::insLoanGetLoanOrder(...)`
- `LendingService::insLoanLtvConvert(...)`
- `LendingService::insLoanProductInfos(...)`
- `LendingService::insLoanRepaidHistory(...)`
- `LendingService::insLoanRepayLoan(...)`
- `PreUpgradeService::getTransactionLog(...)`
- `PreUpgradeService::getDeliveryRecord(...)`
- `PreUpgradeService::getSettlementRecord(...)`
- `PreUpgradeService::getExecutionList(...)`
- `PreUpgradeService::getOrderHistory(...)`
- `PreUpgradeService::getClosedPnl(...)`
- `ReferralService::getCampaignRewards(...)`
- `ReferralService::getCommissionRecords(...)`
- `ReferralService::getUserIdentityProfile(...)`
- `ReferralService::getUserInvitations(...)`
- `SpotMarginService::queryFixedBorrowPenaltyInterest(...)`
- `SpotMarginService::cancelFixedBorrowOrder(...)`
- `SpotXService::getLaunchpoolProjectList(...)`
- `SpotXService::getLaunchpoolUserActivityLog(...)`
- `SpotXService::getLaunchpoolUserCurrentStaking(...)`
- `SpotXService::getLaunchpoolUserHistory(...)`
- `SpotXService::getPuzzleProjectList(...)`
- `SpotXService::getTokenSplashProjectList(...)`
- `SpotXService::getTokenSplashUserActivityParams(...)`
- `SpreadTradeService::getHistory(...)`
- `SpreadTradeService::getSpreadInstrumentsInfo(...)`
- `SpreadTradeService::getSpreadMaxQty(...)`
- `SpreadTradeService::amendSpreadOrder(...)`
- `SpreadTradeService::cancelSpreadOrder(...)`
- `SpreadTradeService::cancelAllSpreadOrders(...)`
- `SpreadTradeService::createSpreadOrder(...)`
- `SpreadTradeService::getSpreadOrderHistory(...)`
- `SpreadTradeService::getSpreadOpenOrders(...)`
- `SpreadTradeService::getSpreadOrderbook(...)`
- `SpreadTradeService::getSpreadRecentTrades(...)`
- `SpreadTradeService::getSpreadTickers(...)`
- `StrategyService::createStrategy(...)`
- `StrategyService::queryList(...)`
- `StrategyService::queryOrderList(...)`
- `StrategyService::stopStrategy(...)`

## 0.1.1 — 2026-10-09

### Added
- `AccountService::demoApplyMoney(...)`
- `AccountService::getOptionAssetInfo(...)`
- `AccountService::getPayInfo(...)`
- `AccountService::getTradeInfoForAnalysis(...)`
- `AssetService::getOverview(...)`
- `AssetService::getCoinGreeks(...)`
- `AssetService::queryCoinChainInfo(...)`
- `AssetService::smallAssetQuote(...)`
- `AssetService::smallAssetConvert(...)`
- `AssetService::querySmallAssetConvertOrder(...)`
- `AssetService::querySmallAssetList(...)`
- `AssetService::getDeliveryRecord(...)`
- `AssetService::setDefaultDepositToAccount(...)`
- `AssetService::queryDepositAddress(...)`
- `AssetService::queryInternalDepositRecords(...)`
- `AssetService::queryDepositRecords(...)`
- `AssetService::querySubMemberDepositAddress(...)`
- `AssetService::querySubMemberDepositRecords(...)`
- `AssetService::convertExecute(...)`
- `AssetService::queryResult(...)`
- `AssetService::queryOrderByPage(...)`
- `AssetService::coinListQuery(...)`
- `AssetService::convertHistoryQuery(...)`
- `AssetService::quoteApply(...)`
- `AssetService::getPortfolioMargin(...)`
- `AssetService::getSettlementRecord(...)`
- `AssetService::getTotalMembersAssets(...)`
- `AssetService::interTransfer(...)`
- `AssetService::accountCoinBalanceQuery(...)`
- `AssetService::interTransferListQuery(...)`
- `AssetService::subMemberListQuery(...)`
- `AssetService::transferCoinListQuery(...)`
- `AssetService::universalTransferListQuery(...)`
- `AssetService::universalTransfer(...)`
- `AssetService::cancelWithdraw(...)`
- `AssetService::sendWithdraw(...)`
- `AssetService::queryWithdrawAddresses(...)`
- `AssetService::queryWithdrawRecords(...)`
- `AssetService::getVaspList(...)`
- `AssetService::getWithdrawableAmountByCoin(...)`
- `CryptoLoanService::getFixedAvailableInventory(...)`
- `CryptoLoanService::getFixedRepaymentHistory(...)`
- `CryptoLoanService::supplyFixed(...)`
- `CryptoLoanService::getFlexibleAvailableInventory(...)`
- `EarnService::listAutoSavings(...)`
- `EarnService::editEarnAutoSavings(...)`
- `MarketService::getOptionBaseCoins(...)`
- `PositionService::getSymbolInfo(...)`
- `SpotMarginService::getTradeCoinState(...)`
- `SpotMarginService::queryFixedAvailableInventory(...)`
- `SpotMarginService::accountFixedBorrow(...)`
- `SpotMarginService::queryFixedBorrowContracts(...)`
- `SpotMarginService::queryFixedBorrowOrders(...)`
- `SpotMarginService::queryFixedBorrowMarket(...)`
- `SpotMarginService::renewFixedBorrow(...)`
- `SpotMarginService::getTradeFlexibleAvailableInventory(...)`
- `SpotMarginService::getTradeAutoRepayMode(...)`
- `SpotMarginService::queryBorrowLiability(...)`
- `SpotMarginService::getTradeMaxBorrowable(...)`
- `SpotMarginService::getTradeRepaymentAvailableAmount(...)`
- `SpotMarginService::setAutoRepayMode(...)`
- `SpotMarginService::spotMarginSetLeverage(...)`
- `SpotMarginService::getTradeState(...)`
- `SpotMarginService::spotMarginSwitchMode(...)`
- `UserService::queryReferralCode(...)`

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## 0.1.0

Initial public release of the official Bybit V5 REST connector for PHP.

### Added
- Full Bybit V5 REST surface across 14 service classes (market, trade, position, account, asset, user, affiliate, broker, cryptoLoan, rfq, spotMargin, earn, p2p, bot) with ~240 typed endpoint methods.
- HMAC-SHA256 request signing (`X-BAPI-SIGN` / `X-BAPI-TIMESTAMP` / `X-BAPI-API-KEY` / `X-BAPI-RECV-WINDOW`) with a byte-identity invariant between the payload signed and the query string on the wire.
- Typed exception hierarchy rooted at `Bybit\Exception\BybitException`: transport-layer (`Timeout`, `Network`, `Server`, `Client`, `Parse`, `Transport`) and API-body (`Api`, `Auth`, `RateLimit`) branches. HTTP `401/403` route to `AuthException`, `429` to `RateLimitException`.
- `Bybit\Configuration` snapshot with credential redaction on every default PHP serialization pathway (`__toString`, `__debugInfo`, `jsonSerialize`); `baseUrl` / `testnet` / `timeout` / `httpClient` are readonly and set via constructor.
- Optional snake_case → camelCase key translation for callers via `Bybit\Util\WireKeys`, wired into every signed and public request.
- `Bybit\Client::raw()` escape hatch for endpoints not yet wrapped by a service class.
- Legacy P2P snake_case envelope (`ret_code` / `ret_msg` / `time_now` / `ext_info`) normalized to the V5 camelCase shape at the response boundary.
- Guzzle-based HTTP transport with `allow_redirects: false` to prevent `X-BAPI-*` header replay via WAF/proxy 302s.
- PHP 8.1 / 8.2 / 8.3 / 8.4 CI matrix, PHPStan level 6, PHP-CS-Fixer, PHPUnit strict mode (`failOnRisky` + `failOnWarning`), Composer archive dry-run, `gitleaks` secret scan.
- Runnable end-to-end example at `examples/quickstart.php`; full pagination + error-handling docs in `README.md`.
