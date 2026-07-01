import oracledb
from flask import Flask, jsonify, request
import json
from flask_cors import CORS
from datetime import datetime, timedelta

print("conseguimoss")
app =Flask(__name__)
CORS(app)

@app.route('/Acountholder',methods=['GET'])
def get_dwh():
    #identity = "20803650"
    identity = str(request.args.get('identity'))
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("Select PERSONALINFOFIRSTNAME, PERSONALINFOSURNAME, Personalinfobirthcity, status from RDS.rds$accountholder where accountholderidentity = '"+identity+"'")
    dwh = c.fetchall()
    c.close()
    conexao.close()
    return jsonify(dwh)

#Another Method: get a only data transaction
#Metodo em falta, acrescentar um tougle para variar se extrai no EWP ou no RDS
@app.route('/transaction', methods=['GET'])
def transactionInfo():
    transacao =""
    TRANSACTIONID = str(request.args.get('TRANSACTIONID'))
    ACCOUNTHOLDERIDENTITY = str(request.args.get('ACCOUNTHOLDERIDENTITY'))
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("SELECT fr.FINANCIALINSTRUCTIONTYPE, fr.transactionid, fr.fromfroid, (select CONCAT(ah.personalinfofirstname, (' '||ah.PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = fr.fromfroid), fr.amount, fr.FROMFROL1PARENTFIRSTNAME, (select CONCAT(ahh.personalinfofirstname,(' '||ahh.PERSONALINFOSURNAME)) from RDS.rds$accountholder ahh where ahh.accountholderidentity = fr.TOACCOUNTHOLDERID), fr.TOACCOUNTHOLDERMSISDN, fr.TOACCOUNTHOLDERID, fr.CONTEXT, fr.finalizedtime, fr.FINANCIALTRANSACTIONID, (select CONCAT(ah.personalinfofirstname,(' '||ah.PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = '"+ACCOUNTHOLDERIDENTITY+"'), FR.FROMINTERNALFEE, case WHEN INSTR(fr.tofrivalue, '@') > 0 THEN SUBSTR(fr.tofrivalue, 1, INSTR(fr.tofrivalue, '@') - 1) ELSE fr.tofrivalue END AS receptor from EWPREPORT.rds$financialreceipt fr where fr.FINANCIALTRANSACTIONID ='"+TRANSACTIONID+"' ")
    Result_EWPREPORT = c.fetchall()
    if(Result_EWPREPORT):
       transacao = Result_EWPREPORT
    else:
       c.execute("SELECT fr.FINANCIALINSTRUCTIONTYPE, fr.transactionid, fr.fromfroid, (select CONCAT(ah.personalinfofirstname, (' '||ah.PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = fr.fromfroid), fr.amount, fr.FROMFROL1PARENTFIRSTNAME, (select CONCAT(ahh.personalinfofirstname,(' '||ahh.PERSONALINFOSURNAME)) from RDS.rds$accountholder ahh where ahh.accountholderidentity = fr.TOACCOUNTHOLDERID), fr.TOACCOUNTHOLDERMSISDN, fr.TOACCOUNTHOLDERID, fr.CONTEXT, fr.finalizedtime, fr.FINANCIALTRANSACTIONID, (select CONCAT(ah.personalinfofirstname,(' '||ah.PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = '"+ACCOUNTHOLDERIDENTITY+"'), FR.FROMINTERNALFEE, case WHEN INSTR(fr.tofrivalue, '@') > 0 THEN SUBSTR(fr.tofrivalue, 1, INSTR(fr.tofrivalue, '@') - 1) ELSE fr.tofrivalue END AS receptor from RDS.rds$financialreceipt fr where fr.FINANCIALTRANSACTIONID ='"+TRANSACTIONID+"' ")
       Result_RDS = c.fetchall()
       transacao = Result_RDS
    c.close()
    conexao.close()
    return json.dumps(transacao,default=str)


#retornar transaçoes com batchid
@app.route('/batchidTransactions', methods=['GET'])
def batchid():
    identity = str(request.args.get('identity'))
    datainicial = str(request.args.get('datainicial'))
    datafinal = str(request.args.get('datafinal'))
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("""
                select 
                frd.status, 
                frd.finalizedtime, 
                frd.financialtransactionid, 
                frd.transactionid, 
                frd.amount, 
                frd.batchid, 
                frd.fromamountbefore, 
                frd.fromamountafter 
                from DSIDASHBOARD.DSIDASHBOARD$FINANCIALRECEIPTCORPORATE frd
                where (frd.FROMFROID = '"""+identity+"""' or frd.TOFROID = '"""+identity+"""') AND  
                frd.FINALIZEDTIME between TO_DATE('"""+datainicial+"""','YYYY-MM-DD') AND TO_DATE('"""+datafinal+"""', 'YYYY-MM-DD') 
                ORDER BY frd.FINALIZEDTIME
            """)
    transacao = c.fetchall()
    c.close()
    conexao.close()
    return json.dumps(transacao,default=str)

#Retornar open Balance de determinado cliente de acordo com a data menor (ou se for uma data)
@app.route('/openbalance',methods=['GET'])
def get_databalance():
    identity = str(request.args.get('identity'))
    # identity = "20803650"
    #datainicial = "2024-06-06"
    #datafinal = "2024-12-07"
    datainicial = str(request.args.get('datainicial'))

    data_dt = datetime.strptime(datainicial, "%Y-%m-%d")
    dia_anterior = data_dt - timedelta(days=1)
    data_saldo = dia_anterior.strftime("%d-%b-%y").upper()
    print(data_saldo)
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("select sl.balance from Saldos.saldo sl where sl.accountholderid='"+identity+"' and sl.reportdate = '"+data_saldo+"'")
    ###########select sl.balance from Saldos.saldo sl where sl.accountholderid='20803650' and sl.balancedate = '05-JUN-24';
    #select sl.balance from Saldos.saldo sl where sl.accountholderid='"+identity+"' and sl.balancedate = '"+data_saldo+"'
    dwh = c.fetchall()
    c.close()
    conexao.close()
    return jsonify(dwh)


# #Retornar open Balance de determinado cliente de acordo com a data menor (ou se for uma data)
# @app.route('/openbalance',methods=['GET'])
# def get_databalance():
#     identity = str(request.args.get('identity'))
#     # identity = "20803650"
#     #datainicial = "2024-06-06"
#     #datafinal = "2024-12-07"
#     datainicial = str(request.args.get('datainicial'))

#     data_dt = datetime.strptime(datainicial, "%Y-%m-%d")
#     dia_anterior = data_dt - timedelta(days=1)
#     data_saldo = dia_anterior.strftime("%d-%b-%y").upper()
#     print(data_saldo)
#     dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
#     conexao = oracledb.connect(user="bjamine", password="Maputo02", dsn=dsn)
#     c = conexao.cursor()
#     c.execute("select sl.balance from Saldos.saldo sl where sl.accountholderid='"+identity+"' and sl.reportdate = '"+data_saldo+"'")
#     ###########select sl.balance from Saldos.saldo sl where sl.accountholderid='20803650' and sl.balancedate = '05-JUN-24';
#     #select sl.balance from Saldos.saldo sl where sl.accountholderid='"+identity+"' and sl.balancedate = '"+data_saldo+"'
#     dwh = c.fetchall()
#     c.close()
#     conexao.close()
#     return jsonify(dwh)


#Retornar open Balance de determinado cliente de acordo com a data menor (ou se for uma data)
@app.route('/openbalance_Corporate',methods=['GET'])
def get_databalance_Corporate():
    identity = str(request.args.get('identity'))
    datainicial = str(request.args.get('datainicial'))
    data_dt = datetime.strptime(datainicial, "%Y-%m-%d")
    dia_anterior = data_dt - timedelta(days=1)
    data_saldo = dia_anterior.strftime("%d-%b-%y").upper()
    print(data_saldo)
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("select sl.balance from SALDOS.saldos$corporate sl where sl.accountholderid='"+identity+"' and sl.reportdate = '"+data_saldo+"'")
    ###########select sl.balance from Saldos.saldo sl where sl.accountholderid='20803650' and sl.balancedate = '05-JUN-24';
    #select sl.balance from Saldos.saldo sl where sl.accountholderid='"+identity+"' and sl.balancedate = '"+data_saldo+"'
    dwh = c.fetchall()
    c.close()
    conexao.close()
    return jsonify(dwh)


@app.route('/CustomerInfo01', methods=['GET'])
def CustomerInfo02():
    identity = str(request.args.get('identity'))
    datainicial = str(request.args.get('datainicial'))
    datafinal = str(request.args.get('datafinal'))
    schema = ""
    c = None
    conexao = None
    cliente = []
    
    # Definicao do schema aconsultar pela data anterior.
    hoje = datetime.today().date()
    tres_meses_atras = hoje - timedelta(days=90)
    if datainicial >= str(tres_meses_atras) and datafinal <= str(hoje):
        schema = "RDS"
    else:
        schema = "EWPREPORT"

    data_dt = datetime.strptime(datainicial, "%Y-%m-%d")
    dia_anterior = data_dt - timedelta(days=1)
    data_saldo = dia_anterior.strftime("%d-%b-%y").upper()
    print(data_saldo)
    try:
        dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
        conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)

        c = conexao.cursor()
        queryExtracto = """ 
            SELECT fr.financialtransactionid,
            TO_CHAR(fr.FINALIZEDTIME, 'DD-MM-YYYY HH24:MI:SS') AS "TRANSACTIONS DATE",
            NVL(fr.EXTERNALTRANSACTIONID, 0) AS "INTERNAL BATCH NUMBER",
            fr.FINANCIALINSTRUCTIONTYPE AS "FININCIAL TYPE OF TRASANCTION",
            fr.status as "TRANSACTION STATUS",
            fr.CURRENCYCODE AS "CURRENCY",
            CASE 
                WHEN INSTR(fr.tofrivalue, '@') > 0 
                    THEN SUBSTR(fr.tofrivalue, 1, INSTR(fr.tofrivalue, '@') - 1)
                ELSE fr.tofrivalue
            END AS receptor,
            CASE
                WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEPOSIT'
                OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CUSTOM_TRANSFER') AND (fr.status = 'SUCCESSFUL')
                THEN '+' || TO_CHAR(fr.AMOUNT)
                WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_IN') AND (fr.status = 'SUCCESSFUL') THEN
                    CASE
                        WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                                            WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT)   -- enviou => débito
                                            ELSE TO_CHAR(fr.AMOUNT)  -- nem remetente nem destinatário (não deve ocorrer)
                                        END
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                                WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT) -- enviou => débito
                                ELSE TO_CHAR(fr.AMOUNT)  -- nem remetente nem destinatário (não deve ocorrer)
                            END

                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
                        THEN '-' || TO_CHAR(fr.AMOUNT)

                                WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
                                    CASE 
                                        WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                                        WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT)   -- enviou => débito
                                        ELSE TO_CHAR(fr.AMOUNT)   -- nem remetente nem destinatário (não deve ocorrer)
                                    END

                                ELSE TO_CHAR(fr.AMOUNT)
                            END AS "AMOUNT",
                            NVL(fr.frominternalfee, 0) AS "FEE",
                            --( aqui deve se colocar o -1  na data select sl.balance from Saldos.saldo sl where sl.accountholderid='"""+identity+"""' and sl.balancedate = '"""+data_saldo+"""') +
                            (select DISTINCT sl.balance from SALDOS.saldos$corporate sl where sl.accountholderid='"""+identity+"""' and sl.reportdate = '"""+data_saldo+"""') +
                SUM( CASE
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEPOSIT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CUSTOM_TRANSFER'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'REVERSAL_FEE') AND (fr.status = 'SUCCESSFUL')
                        THEN fr.AMOUNT
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_IN') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                                WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END

                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                                WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT_FEE') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                                WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END

                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
                        THEN -fr.AMOUNT
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                                WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END

                        ELSE 0
                    END
                ) OVER (
                    ORDER BY fr.FINALIZEDTIME
                    ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW)
                -sum( CASE
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.fromfroid = '"""+identity+"""' THEN NVL(fr.frominternalfee, 0)   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END
                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
                        OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
                        THEN NVL(fr.frominternalfee, 0)

                        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
                            CASE
                                WHEN fr.fromfroid = '"""+identity+"""' THEN NVL(fr.frominternalfee, 0)   -- enviou => débito
                                ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                            END
                    ELSE 0
                    END
                )OVER (
                    ORDER BY fr.FINALIZEDTIME
                    ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
                )
                AS "BALANCE AFTER TRANSACTION",
                fr.transactionid
            FROM """+schema+""".rds$financialreceipt fr
            WHERE (fr.FROMFROID = '"""+identity+"""' or fr.TOFROID = '"""+identity+"""') AND fr.FINALIZEDTIME between TO_DATE('"""+datainicial+"""','YYYY-MM-DD') AND TO_DATE('"""+datafinal+"""', 'YYYY-MM-DD')
            ORDER BY fr.FINALIZEDTIME
            """
        c.execute(queryExtracto)
        cliente = c.fetchall()

    except oracledb.DatabaseError as e:
        error, = e.args
        print("Erro Oracle:", error.message)
        cliente = "ocorreu uma falha na bd"

    except Exception as e:
        print("Erro geral:", e)
        cliente = "ocorreu uma falha inesperada"

    finally:
        if c:
            c.close()
        if conexao:
            conexao.close()

    return json.dumps(cliente, default=str)


@app.route('/accountholder-id', methods=['GET'])
def get_accountholder_id():
    msisdn = request.args.get('msisdn')

    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()

    c.execute("""
        SELECT ACCOUNTHOLDERID
        FROM RDS.RDS$AHIDENTITIES
        WHERE IDENTITY = :1 AND IDENTITYTYPE = 'MSISDN'
    """, [msisdn])

    result = c.fetchone()
    c.close()
    conexao.close()

    if result:
        return jsonify({'accountholderid': result[0]})
    else:
        return jsonify({'error': 'AccountHolderId not found'}), 404


#information single cliente
@app.route('/CustomerInfo01-singleCliente', methods=['GET'])
def CustomerTranactionSingleClient():
    identity = str(request.args.get('identity'))
    datainicial = str(request.args.get('datainicial'))
    datafinal = str(request.args.get('datafinal'))
    schema = ""
    # print(datainicial)

    hoje = datetime.today().date()
    tres_meses_atras = hoje - timedelta(days=90)
    if datainicial >= str(tres_meses_atras) and datafinal <= str(hoje):
        schema = "RDS"
    else:
        schema = "EWPREPORT"

    data_dt = datetime.strptime(datainicial, "%Y-%m-%d")
    dia_anterior = data_dt - timedelta(days=0)
    data_saldo = dia_anterior.strftime("%d-%b-%y").upper()
    print(data_saldo)
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    queryExtracto = """ SELECT fr.financialtransactionid,
    TO_CHAR(fr.FINALIZEDTIME, 'DD-MM-YYYY HH24:MI:SS') AS "TRANSACTIONS DATE",
    fr.FINANCIALINSTRUCTIONTYPE AS "FININCIAL TYPE OF TRASANCTION",
    fr.status as "TRANSACTION STATUS",
    fr.CURRENCYCODE AS "CURRENCY",
    (Select CONCAT(personalinfofirstname,(' '||PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = fr.fromfroid) as "EMISSOR",
    (select CONCAT(personalinfofirstname,(' '||PERSONALINFOSURNAME)) from RDS.rds$accountholder ah where ah.accountholderidentity = fr.tofroid) as "RECEPTOR",
    CASE
        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEPOSIT'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CUSTOM_TRANSFER') AND (fr.status = 'SUCCESSFUL')
        THEN '+' || TO_CHAR(fr.AMOUNT)
        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_IN') AND (fr.status = 'SUCCESSFUL') THEN
            CASE
                WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT)   -- enviou => débito
                ELSE TO_CHAR(fr.AMOUNT)  -- nem remetente nem destinatário (não deve ocorrer)
            END
        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
            CASE
                WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT) -- enviou => débito
                ELSE TO_CHAR(fr.AMOUNT)  -- nem remetente nem destinatário (não deve ocorrer)
            END

        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
          OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
        THEN '-' || TO_CHAR(fr.AMOUNT)

        WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
            CASE 
                WHEN fr.tofroid = '"""+identity+"""' THEN '+' || TO_CHAR(fr.AMOUNT)  -- recebeu => crédito
                WHEN fr.fromfroid = '"""+identity+"""' THEN '-' || TO_CHAR(fr.AMOUNT)   -- enviou => débito
                ELSE TO_CHAR(fr.AMOUNT)   -- nem remetente nem destinatário (não deve ocorrer)
            END

        ELSE TO_CHAR(fr.AMOUNT)
    END AS "AMOUNT",
    NVL(fr.frominternalfee, 0) AS "FEE",
    --(select sl.balance from Saldos.saldo sl where sl.accountholderid='"""+identity+"""' and sl.balancedate = '"""+data_saldo+"""') +
    (select DISTINCT sl.balance from Saldos.saldo sl where sl.accountholderid='"""+identity+"""' and sl.reportdate = '"""+data_saldo+"""') +
    SUM( CASE
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEPOSIT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CUSTOM_TRANSFER'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'REVERSAL_FEE') AND (fr.status = 'SUCCESSFUL')
            THEN fr.AMOUNT
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_IN') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                    WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END

            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                    WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT_FEE') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                    WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END

            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
            THEN -fr.AMOUNT
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.tofroid = '"""+identity+"""' THEN fr.AMOUNT  -- recebeu => crédito
                    WHEN fr.fromfroid = '"""+identity+"""' THEN -fr.AMOUNT   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END

            ELSE 0
        END
    ) OVER (
        ORDER BY fr.FINALIZEDTIME
        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW)
     -sum( CASE
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.fromfroid = '"""+identity+"""' THEN NVL(fr.frominternalfee, 0)   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END
            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'CASH_OUT_ATM'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'TRANSFER_TO_ANY_BANK_ACCOUNT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'WITHDRAWAL'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'DEBIT'
              OR UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'PAYMENT_SEND') AND (fr.status = 'SUCCESSFUL')
            THEN NVL(fr.frominternalfee, 0)

            WHEN (UPPER(fr.FINANCIALINSTRUCTIONTYPE) LIKE 'ADJUSTMENT') AND (fr.status = 'SUCCESSFUL') THEN
                CASE
                    WHEN fr.fromfroid = '"""+identity+"""' THEN NVL(fr.frominternalfee, 0)   -- enviou => débito
                    ELSE 0  -- nem remetente nem destinatário (não deve ocorrer)
                END
         ELSE 0
        END
    )OVER (
        ORDER BY fr.FINALIZEDTIME
        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW
    )
    AS "BALANCE AFTER TRANSACTION",
    fr.transactionid
FROM """+schema+""".rds$financialreceipt fr
WHERE (fr.FROMFROID = '"""+identity+"""' or fr.TOFROID = '"""+identity+"""') AND fr.FINALIZEDTIME between TO_DATE('"""+datainicial+"""','YYYY-MM-DD') AND TO_DATE('"""+datafinal+"""', 'YYYY-MM-DD')
ORDER BY fr.FINALIZEDTIME
"""
    #c.execute("Select fr.id, ah.accountholderidentity as Client_Code, CONCAT(ah.personalinfofirstname,(' '||ah.PERSONALINFOSURNAME))  as CLIENT_NAME, ah.Status as Client_Status , ah.profilename as PROFILENAME, fr.FINANCIALINSTRUCTIONTYPE, fr.toserviceprovider, fr.status as TRANSACTION_STATUS, fr.FINALIZEDTIME TRANSACTIONS_DATE, to_char(fr.FINALIZEDTIME, 'Month') as MES, fr.AMOUNT, (Select CONCAT(personalinfofirstname,(' '||PERSONALINFOSURNAME)) from RDS.rds$accountholder where fr.fromfroid = accountholderidentity) as EMISSOR, (select CONCAT(personalinfofirstname,(' '||PERSONALINFOSURNAME)) from RDS.rds$accountholder where fr.tofroid = accountholderidentity) as RECEPTOR From EWPREPORT.rds$financialreceipt fr, RDS.rds$accountholder ah Where (fr.FROMFROID = ah.accountholderidentity or fr.TOFROID = ah.accountholderidentity) and ah.accountholderidentity = (select ah.ACCOUNTHOLDERIDENTITY from RDS.RDS$ACCOUNTHOLDER ah, RDS.RDS$AHIDENTITIES ai where ah.ACCOUNTHOLDERIDENTITY=ai.ACCOUNTHOLDERID and ai.IDENTITY='"+identity+"' and ai.IDENTITYTYPE='MSISDN') and fr.FINALIZEDTIME between TO_DATE('"+datainicial+"','YYYY-MM-DD') AND TO_DATE('"+datafinal+"', 'YYYY-MM-DD') order by fr.FINALIZEDTIME")
    c.execute(queryExtracto)
    cliente = c.fetchall()
    c.close()
    conexao.close()
    return json.dumps(cliente,default=str)


# Extracto tirado dos ficheiros
@app.route('/extracto_ficheiros_corporate', methods=['GET'])
def extrecto_ficheiros():
    identity = str(request.args.get('identity'))
    datainicial = str(request.args.get('datainicial'))
    datafinal = str(request.args.get('datafinal'))
    dsn = oracledb.makedsn("10.100.59.12", "1521", service_name="DWH")
    conexao = oracledb.connect(user="extratos", password="Maputo02", dsn=dsn)
    c = conexao.cursor()
    c.execute("""
                select
                DISTINCT 
                frd.financialtransactionid AS TransactionID, 
                frd.finalizedtime AS TransactionDate, 
                frd.batchid AS "Batch Number",
                frd.transfertype AS "Type of Transaction", 
                frd.status AS "Transaction Status",
                frd.currencycode AS Currency,
                frd.tofrivalue AS Recipient,
                frd.amount AS Amount,
                frd.frominternalfee AS Fromfee,
                frd.fromamountafter AS Balance,
                frd.fromamountbefore AS "saldo antes"
                from DSIDASHBOARD.DSIDASHBOARD$FINANCIALRECEIPTCORPORATE frd
                where (frd.FROMFROID = '"""+identity+"""' or frd.TOFROID = '"""+identity+"""') AND  
                frd.FINALIZEDTIME between TO_DATE('"""+datainicial+"""','YYYY-MM-DD') AND TO_DATE('"""+datafinal+"""', 'YYYY-MM-DD') 
                ORDER BY frd.FINALIZEDTIME
            """)
    transacao = c.fetchall()
    c.close()
    conexao.close()
    return json.dumps(transacao,default=str)
#Another route
# @app.route('/CustomerInfo02/', methods=['GET'])
# def CustomerInfo02():
#     identity = str(request.args.get('identity'))
#     dsn = oracledb.makedsn("10.100.57.161", "1521", service_name="DWH")
#     conexao = oracledb.connect(user="dsidashboard", password="Maputo02", dsn=dsn)
#     c = conexao.cursor()
#     c.execute("SELECT fr.FINANCIALTRANSACTIONID,CASE WHEN '"+identity+"' = fr.FROMFROMSISDN THEN ah.personalinfofirstname ELSE (select personalinfofirstname from RDS.rds$accountholder where accountholderidentity =  fr.TOFROID) END PERSONALINFOFIRSTNAME , CASE WHEN '"+identity+"' = fr.FROMFROMSISDN THEN ah.PERSONALINFOSURNAME ELSE (select PERSONALINFOSURNAME from RDS.rds$accountholder where accountholderidentity =  fr.TOFROID) END PERSONALINFOSURNAME , CASE WHEN '"+identity+"' = fr.FROMFROMSISDN THEN ah.PROFILENAME ELSE (select PROFILENAME from RDS.rds$accountholder where accountholderidentity =  fr.TOFROID) END PROFILENAME , fr.FINANCIALINSTRUCTIONTYPE, fr.TOSERVICEPROVIDER, fr.amount, fr.finalizedtime, CASE WHEN '"+identity+"' = fr.FROMFROMSISDN THEN ah.accountholderidentity ELSE (select accountholderidentity from RDS.rds$accountholder where accountholderidentity =  fr.TOFROID) END accountholderidentity, FR.FROMINTERNALFEE FROM RDS.rds$financialreceipt fr JOIN RDS.rds$accountholder ah on fr.fromfroid = ah.accountholderidentity where fr.STATUS = 'SUCCESSFUL' and (fr.FROMFROMSISDN = '"+identity+"' or  fr.TOFROMSISDN = '"+identity+"')")
#     cliente = c.fetchall()
#     c.close()
#     conexao.close()
#     return json.dumps(cliente,default=str)


#     return jsonify(happyhour)


if __name__ == "__main__":
    app.run(debug=True, port=5011)
