import tkinter as tk
from tkinter import *
from tkinter import messagebox, ttk
import random
import time
import datetime

root = Tk()
root.geometry("1366x750+0+0")
root.title("Online Restaurant System")

top = Frame(root, width=1366, height=150, bd=12, relief="raise")
top.pack(side=TOP)
l1title = Label(top, text="\t Restaurant System \t", font=("Arial", 35, "bold"))
l1title.place(x=200, y=30)

fg = Frame(root, width=1366, height=650, bd=10, relief="raise")
fg.pack(side=TOP)

f1 = Frame(fg, width=450, height=650, bd=2, relief="raise")
f1.pack(side=LEFT)

center = Frame(fg, width=450, height=600, relief="raise")
center.pack(side=LEFT)

center1 = Frame(center, width=450, height=300, bd=2, relief="raise")
center1.pack(side=TOP)

center2 = Frame(center, width=450, height=600, bd=2, relief="raise")
center2.pack(side=BOTTOM)

right = Frame(fg, width=450, height=650, bd=2, relief="raise")
right.pack(side=RIGHT)

# Variables
var1=IntVar(); var2=IntVar(); var3=IntVar(); var4=IntVar()
var5=IntVar(); var6=IntVar(); var7=IntVar(); var8=IntVar()
var9=IntVar(); var10=IntVar(); var11=IntVar(); var12=IntVar()
var13=IntVar(); var14=IntVar(); var15=IntVar(); var16=IntVar()
var17=IntVar(); var18=IntVar(); var19=IntVar(); var20=IntVar()
var21=IntVar(); var22=StringVar()

varfries=StringVar(); varsalad=StringVar(); varhumburger=StringVar()
varonion=StringVar(); varchicken=StringVar(); varfish=StringVar()
varcheese=StringVar(); varchicken2=StringVar(); varhashb=StringVar()
vartoast=StringVar(); varpan=StringVar(); varpine=StringVar()
varchoc=StringVar(); vartea=StringVar(); varcola=StringVar()
varcoff=StringVar(); varoran=StringVar(); varwat=StringVar()
varvani=StringVar(); varvanish=StringVar(); varstraw=StringVar()
vartotal=StringVar(); varsubtotal=StringVar(); vartax=StringVar()
varchange=StringVar(); varpayment=StringVar()

# Set defaults
for v in [varfries,varsalad,varhumburger,varonion,varchicken,varfish,
          varcheese,varchicken2,varhashb,vartoast,varpan,varpine,varchoc,
          vartea,varcola,varcoff,varoran,varwat,varvani,varvanish,varstraw,
          vartotal,varsubtotal,vartax,varchange,varpayment]:
    v.set("0")
var22.set("")

def reset():
    for v in [varfries,varsalad,varhumburger,varonion,varchicken,varfish,
              varcheese,varchicken2,varhashb,vartoast,varpan,varpine,varchoc,
              vartea,varcola,varcoff,varoran,varwat,varvani,varvanish,varstraw,
              vartotal,varsubtotal,vartax,varchange,varpayment]:
        v.set("0")
    for txt in [txtfries,txtsalad,txthumburger,txtonion,txtchicken,txtfish,
                txtcheese,txtchicken2,txthashb,txttoast,txtpan,txtpine,txtchoc,
                txttea,txtcola,txtcoff,txtoran,txtwat,txtvani,txtvanish,txtstraw,
                txttotal,txtsub,txttax,txtchange,txtpay]:
        txt.configure(state=DISABLED)

def iExit():
    if messagebox.askyesno("Restaurant System", "Do you want to log out?"):
        root.destroy()

def toggle_entry(var, entry, strvar):
    if var.get() == 1:
        entry.configure(state=NORMAL)
        strvar.set("")
    else:
        entry.configure(state=DISABLED)
        strvar.set("0")

def costmeal():
    try:
        vals = [varfries,varsalad,varhumburger,varonion,varchicken,varfish,
                varcheese,varchicken2,varhashb,vartoast,varpan,varpine,varchoc,
                vartea,varcola,varcoff,varoran,varwat,varvani,varvanish,varstraw]
        prices = [1.20,2.30,3.10,1.30,3.30,3.50,3.80,3.80,1.27,1.50,
                  1.20,2.20,2.70,1.50,1.20,1.90,1.10,1.50,2.50,2.20,2.60]
        
        meals = [float(v.get()) for v in vals]
        icost = sum(m*p for m,p in zip(meals, prices))
        itax = (icost * 3.4) / 100
        
        vartax.set(f"${itax:.2f}")
        varsubtotal.set(f"${icost:.2f}")
        vartotal.set(f"${(icost+itax):.2f}")
        
        if var22.get() == "Cash":
            try:
                ichange = float(varpayment.get()) - (icost + itax)
                varchange.set(f"${ichange:.2f}")
            except:
                varchange.set("$0.00")
        else:
            varpayment.set("N/A")
            varchange.set("N/A")
    except ValueError:
        messagebox.showerror("Error", "Please enter valid quantities!")

# Frame 1 - Fast Food
Label(f1, text="Fast Food Meal", font=("Arial", 20, "bold")).grid(row=0, column=0, columnspan=3)

items_f1 = [
    ("Fries\t\t$1.20", var1, varfries),
    ("Salad\t\t$2.30", var2, varsalad),
    ("Hamburger\t$3.10", var3, varhumburger),
    ("Onion Rings\t$1.30", var4, varonion),
    ("Chicken Salad\t$3.30", var5, varchicken),
    ("Fish Sandwich\t$3.50", var6, varfish),
    ("Cheese Sandwich\t$3.80", var7, varcheese),
    ("Chicken Sandwich $3.80", var8, varchicken2),
]
entries_f1 = []
for i, (text, var, strvar) in enumerate(items_f1):
    e = Entry(f1, font=("Arial", 14, "bold"), textvariable=strvar, width=6, state=DISABLED)
    cb = Checkbutton(f1, text=text, variable=var, onvalue=1, offvalue=0,
                     font=("Arial", 14, "bold"),
                     command=lambda v=var, e=e, s=strvar: toggle_entry(v, e, s))
    cb.grid(row=i+1, column=0, sticky=W)
    e.grid(row=i+1, column=2)
    entries_f1.append(e)

txtfries,txtsalad,txthumburger,txtonion,txtchicken,txtfish,txtcheese,txtchicken2 = entries_f1

# Frame 2 - Desserts
Label(center1, text="Desserts", font=("Arial", 20, "bold")).grid(row=0, column=0)

items_c1 = [
    ("Hash Brown\t$1.27", var9, varhashb),
    ("Toasted Bagel\t$1.50", var10, vartoast),
    ("Pancake Syrup\t$1.20", var11, varpan),
    ("Pineapple Stick\t$2.20", var12, varpine),
    ("Chocolate Muffin\t$2.70", var13, varchoc),
]
entries_c1 = []
for i, (text, var, strvar) in enumerate(items_c1):
    e = Entry(center1, font=("Arial", 14, "bold"), textvariable=strvar, width=6, state=DISABLED)
    cb = Checkbutton(center1, text=text, variable=var, onvalue=1, offvalue=0,
                     font=("Arial", 14, "bold"),
                     command=lambda v=var, e=e, s=strvar: toggle_entry(v, e, s))
    cb.grid(row=i+1, column=0, sticky=W)
    e.grid(row=i+1, column=2)
    entries_c1.append(e)

txthashb,txttoast,txtpan,txtpine,txtchoc = entries_c1

# Frame 3 - Payment
Label(center2, text="Payment", font=("Arial", 20, "bold")).grid(row=0, column=0, sticky=W)

cmbpay = ttk.Combobox(center2, textvariable=var22, state='readonly', font=("Arial", 13, "bold"))
cmbpay['values'] = ('Cash', 'Master card', 'visa card', 'debit card')
cmbpay.current(0)
cmbpay.grid(row=1, column=0)

txtpay = Entry(center2, textvariable=varpayment, font=("Arial", 13, "bold"), width=8)
txtpay.grid(row=3, column=0)

Label(center2, text="Change", font=("Arial", 13, "bold")).grid(row=1, column=1, sticky=W)
txtchange = Entry(center2, font=("Arial", 13, "bold"), width=8, textvariable=varchange)
txtchange.grid(row=1, column=2)

Label(center2, text="Tax", font=("Arial", 13, "bold")).grid(row=2, column=1, sticky=W)
txttax = Entry(center2, font=("Arial", 13, "bold"), textvariable=vartax, width=8, state=DISABLED)
txttax.grid(row=2, column=2)

Label(center2, text="Sub Total", font=("Arial", 13, "bold")).grid(row=3, column=1, sticky=W)
txtsub = Entry(center2, font=("Arial", 13, "bold"), textvariable=varsubtotal, width=8, state=DISABLED)
txtsub.grid(row=3, column=2)

Label(center2, text="Total", font=("Arial", 13, "bold")).grid(row=4, column=1, sticky=W)
txttotal = Entry(center2, font=("Arial", 13, "bold"), textvariable=vartotal, width=8, state=DISABLED)
txttotal.grid(row=4, column=2)

Button(center2, text="Total", font=("Arial", 13, "bold"), command=costmeal).grid(row=5, column=0)
Button(center2, text="Reset", font=("Arial", 13, "bold"), command=reset).grid(row=5, column=1)
Button(center2, text="Log Out", font=("Arial", 13, "bold"), command=iExit).grid(row=5, column=2)

# Frame 4 - Drinks
Label(right, text="Drinks", font=("Arial", 20, "bold")).grid(row=0, column=0)

items_drinks = [
    ("Tea\t$1.50", var14, vartea),
    ("Cola\t$1.20", var15, varcola),
    ("Coffee\t$1.90", var16, varcoff),
    ("Orange\t$1.10", var17, varoran),
    ("Water\t$1.50", var18, varwat),
]
entries_drinks = []
for i, (text, var, strvar) in enumerate(items_drinks):
    e = Entry(right, font=("Arial", 14, "bold"), textvariable=strvar, width=6, state=DISABLED)
    cb = Checkbutton(right, text=text, variable=var, onvalue=1, offvalue=0,
                     font=("Arial", 14, "bold"),
                     command=lambda v=var, e=e, s=strvar: toggle_entry(v, e, s))
    cb.grid(row=i+1, column=0, sticky=W)
    e.grid(row=i+1, column=1)
    entries_drinks.append(e)

txttea,txtcola,txtcoff,txtoran,txtwat = entries_drinks

Label(right, text="Shakes", font=("Arial", 20, "bold")).grid(row=6, column=0)

items_shakes = [
    ("Vanilla Cone\t$2.50", var19, varvani),
    ("Vanilla Shake\t$2.20", var20, varvanish),
    ("Strawberry Shake $2.60", var21, varstraw),
]
entries_shakes = []
for i, (text, var, strvar) in enumerate(items_shakes):
    e = Entry(right, font=("Arial", 14, "bold"), textvariable=strvar, width=6, state=DISABLED)
    cb = Checkbutton(right, text=text, variable=var, onvalue=1, offvalue=0,
                     font=("Arial", 14, "bold"),
                     command=lambda v=var, e=e, s=strvar: toggle_entry(v, e, s))
    cb.grid(row=i+7, column=0, sticky=W)
    e.grid(row=i+7, column=1)
    entries_shakes.append(e)

txtvani,txtvanish,txtstraw = entries_shakes

root.mainloop()