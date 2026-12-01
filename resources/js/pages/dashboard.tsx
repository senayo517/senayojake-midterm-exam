import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/react';
import { ArrowUpRight, BriefcaseBusiness, CalendarClock, CircleDollarSign, Clock3, Plus, Search, X, type LucideIcon } from 'lucide-react';
import { useMemo, useState, type FormEvent, type ReactNode } from 'react';

type Loan = {
    id: number;
    customer_id_no: string;
    customer_name: string;
    item_category: string;
    item_description: string;
    appraised_value: string;
    loan_amount: string;
    monthly_interest_rate: string;
    loan_date: string;
    maturity_date: string;
    interest_due: string;
    loan_status: string;
};

type DashboardProps = {
    stats: {
        activeLoans: number;
        portfolioValue: number;
        interestDue: number;
        dueSoon: number;
        customers: number;
        totalLoans: number;
    };
    recentLoans: Loan[];
};

type LoanForm = {
    customer_id_no: string;
    customer_name: string;
    item_category: string;
    item_description: string;
    appraised_value: string;
    loan_amount: string;
    monthly_interest_rate: string;
    loan_date: string;
    maturity_date: string;
    loan_status: string;
};

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: '/dashboard' }];

function localDate(date: Date): string {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function money(value: number | string): string {
    return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: 'PHP',
        maximumFractionDigits: 2,
    }).format(Number(value) || 0);
}

function displayDate(value: string): string {
    const date = new Date(`${value.slice(0, 10)}T00:00:00`);

    return Number.isNaN(date.getTime()) ? value : new Intl.DateTimeFormat('en', { month: 'short', day: 'numeric', year: 'numeric' }).format(date);
}

function statusStyle(status: string): string {
    switch (status.toLowerCase()) {
        case 'active':
            return 'bg-emerald-50 text-emerald-700 ring-emerald-600/20 dark:bg-emerald-400/10 dark:text-emerald-300';
        case 'overdue':
            return 'bg-rose-50 text-rose-700 ring-rose-600/20 dark:bg-rose-400/10 dark:text-rose-300';
        case 'redeemed':
        case 'closed':
            return 'bg-slate-100 text-slate-600 ring-slate-500/20 dark:bg-slate-400/10 dark:text-slate-300';
        default:
            return 'bg-amber-50 text-amber-700 ring-amber-600/20 dark:bg-amber-400/10 dark:text-amber-300';
    }
}

function Field({ label, name, error, children }: { label: string; name: string; error?: string; children: ReactNode }) {
    return (
        <div className="space-y-1.5">
            <label htmlFor={name} className="text-sm font-medium">
                {label}
            </label>
            {children}
            {error && <p className="text-destructive text-xs">{error}</p>}
        </div>
    );
}

export default function Dashboard({ stats, recentLoans }: DashboardProps) {
    const [search, setSearch] = useState('');
    const [showForm, setShowForm] = useState(false);
    const [notice, setNotice] = useState('');
    const today = new Date();
    const maturity = new Date(today);
    maturity.setDate(maturity.getDate() + 30);

    const form = useForm<LoanForm>({
        customer_id_no: '',
        customer_name: '',
        item_category: '',
        item_description: '',
        appraised_value: '',
        loan_amount: '',
        monthly_interest_rate: '5',
        loan_date: localDate(today),
        maturity_date: localDate(maturity),
        loan_status: 'active',
    });

    const filteredLoans = useMemo(() => {
        const query = search.trim().toLowerCase();

        if (!query) return recentLoans;

        return recentLoans.filter((loan) =>
            [loan.customer_name, loan.customer_id_no, loan.item_category, loan.item_description, loan.loan_status]
                .join(' ')
                .toLowerCase()
                .includes(query),
        );
    }, [recentLoans, search]);

    const maxLoan = (Number(form.data.appraised_value) || 0) * 0.7;
    const estimatedInterest =
        (Number(form.data.loan_amount) || 0) *
        ((Number(form.data.monthly_interest_rate) || 0) > 1
            ? (Number(form.data.monthly_interest_rate) || 0) / 100
            : Number(form.data.monthly_interest_rate) || 0);

    function submitLoan(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();
        setNotice('');
        form.post('/pawn-loans', {
            onSuccess: () => {
                setShowForm(false);
                setNotice('Pawn loan created successfully.');
                form.reset();
            },
        });
    }

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Pawnshop dashboard" />
            <main className="space-y-8 p-4 md:p-8">
                <section className="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div>
                        <p className="text-muted-foreground text-sm font-medium">
                            {new Intl.DateTimeFormat('en', { weekday: 'long', month: 'long', day: 'numeric' }).format(today)}
                        </p>
                        <h1 className="mt-1 text-3xl font-semibold tracking-tight">Pawnshop overview</h1>
                        <p className="text-muted-foreground mt-2 text-sm">Manage your loans and keep track of upcoming maturities.</p>
                    </div>
                    <Button onClick={() => setShowForm(true)} className="self-start sm:self-auto">
                        <Plus /> Create a loan
                    </Button>
                </section>

                {notice && (
                    <div
                        role="status"
                        className="flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200"
                    >
                        {notice}
                        <button type="button" onClick={() => setNotice('')} aria-label="Dismiss notification">
                            <X className="size-4" />
                        </button>
                    </div>
                )}

                <section aria-label="Loan summary" className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <StatCard
                        label="Active loans"
                        value={stats.activeLoans.toLocaleString()}
                        detail={`${stats.totalLoans.toLocaleString()} total loans`}
                        icon={BriefcaseBusiness}
                    />
                    <StatCard
                        label="Active portfolio"
                        value={money(stats.portfolioValue)}
                        detail="Principal currently on loan"
                        icon={CircleDollarSign}
                    />
                    <StatCard label="Interest due" value={money(stats.interestDue)} detail="Expected monthly interest" icon={ArrowUpRight} />
                    <StatCard
                        label="Maturing this week"
                        value={stats.dueSoon.toLocaleString()}
                        detail={`${stats.customers.toLocaleString()} customers on record`}
                        icon={CalendarClock}
                        highlight={stats.dueSoon > 0}
                    />
                </section>

                <section id="loans" className="bg-card scroll-mt-6 overflow-hidden rounded-xl border">
                    <div className="flex flex-col gap-4 border-b p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 className="text-lg font-semibold">Recent pawn loans</h2>
                            <p className="text-muted-foreground mt-1 text-sm">The latest loan activity recorded in your shop.</p>
                        </div>
                        <div className="relative w-full sm:max-w-xs">
                            <Search className="text-muted-foreground absolute top-1/2 left-3 size-4 -translate-y-1/2" />
                            <Input
                                aria-label="Search loans"
                                value={search}
                                onChange={(event) => setSearch(event.target.value)}
                                placeholder="Search customer or item"
                                className="pl-9"
                            />
                        </div>
                    </div>

                    {filteredLoans.length === 0 ? (
                        <div className="flex flex-col items-center px-6 py-16 text-center">
                            <div className="bg-muted mb-4 rounded-full p-4">
                                {recentLoans.length === 0 ? (
                                    <BriefcaseBusiness className="text-muted-foreground size-6" />
                                ) : (
                                    <Search className="text-muted-foreground size-6" />
                                )}
                            </div>
                            <h3 className="font-medium">{recentLoans.length === 0 ? 'No loans recorded yet' : 'No matching loans'}</h3>
                            <p className="text-muted-foreground mt-1 max-w-sm text-sm">
                                {recentLoans.length === 0
                                    ? 'Create your first pawn loan to start tracking customers and maturities.'
                                    : 'Try a different name, ID, or item description.'}
                            </p>
                            {recentLoans.length === 0 && (
                                <Button onClick={() => setShowForm(true)} className="mt-5">
                                    <Plus /> Create your first loan
                                </Button>
                            )}
                        </div>
                    ) : (
                        <>
                            <div className="hidden overflow-x-auto md:block">
                                <table className="w-full text-left text-sm">
                                    <thead className="bg-muted/40 text-muted-foreground text-xs tracking-wide uppercase">
                                        <tr>
                                            <th className="px-5 py-3 font-medium">Customer</th>
                                            <th className="px-5 py-3 font-medium">Pawned item</th>
                                            <th className="px-5 py-3 font-medium">Loan date</th>
                                            <th className="px-5 py-3 font-medium">Maturity</th>
                                            <th className="px-5 py-3 text-right font-medium">Loan amount</th>
                                            <th className="px-5 py-3 text-right font-medium">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-y">
                                        {filteredLoans.map((loan) => (
                                            <tr key={loan.id} className="hover:bg-muted/30 transition-colors">
                                                <td className="px-5 py-4">
                                                    <p className="font-medium">{loan.customer_name}</p>
                                                    <p className="text-muted-foreground mt-0.5 text-xs">{loan.customer_id_no}</p>
                                                </td>
                                                <td className="max-w-64 px-5 py-4">
                                                    <p className="font-medium">{loan.item_category}</p>
                                                    <p className="text-muted-foreground mt-0.5 truncate text-xs">{loan.item_description}</p>
                                                </td>
                                                <td className="text-muted-foreground px-5 py-4 whitespace-nowrap">{displayDate(loan.loan_date)}</td>
                                                <td className="text-muted-foreground px-5 py-4 whitespace-nowrap">
                                                    {displayDate(loan.maturity_date)}
                                                </td>
                                                <td className="px-5 py-4 text-right font-medium whitespace-nowrap">{money(loan.loan_amount)}</td>
                                                <td className="px-5 py-4 text-right">
                                                    <span
                                                        className={`inline-flex rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset ${statusStyle(loan.loan_status)}`}
                                                    >
                                                        {loan.loan_status}
                                                    </span>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                            <div className="divide-y md:hidden">
                                {filteredLoans.map((loan) => (
                                    <article key={loan.id} className="space-y-3 p-4">
                                        <div className="flex items-start justify-between gap-3">
                                            <div>
                                                <p className="font-medium">{loan.customer_name}</p>
                                                <p className="text-muted-foreground text-xs">{loan.customer_id_no}</p>
                                            </div>
                                            <span
                                                className={`inline-flex rounded-full px-2.5 py-1 text-xs font-medium capitalize ring-1 ring-inset ${statusStyle(loan.loan_status)}`}
                                            >
                                                {loan.loan_status}
                                            </span>
                                        </div>
                                        <p className="text-sm">
                                            {loan.item_category} <span className="text-muted-foreground">· {loan.item_description}</span>
                                        </p>
                                        <div className="text-muted-foreground flex justify-between text-xs">
                                            <span>Matures {displayDate(loan.maturity_date)}</span>
                                            <span className="text-foreground font-semibold">{money(loan.loan_amount)}</span>
                                        </div>
                                    </article>
                                ))}
                            </div>
                        </>
                    )}
                    <div className="bg-muted/20 text-muted-foreground flex items-center justify-between border-t px-5 py-3 text-xs">
                        <span>
                            Showing {filteredLoans.length} of {recentLoans.length} recent loans
                        </span>
                        <span className="inline-flex items-center gap-1">
                            <Clock3 className="size-3.5" /> Updated just now
                        </span>
                    </div>
                </section>
            </main>

            {showForm && (
                <div
                    className="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
                    onMouseDown={(event) => {
                        if (event.target === event.currentTarget && !form.processing) setShowForm(false);
                    }}
                >
                    <section
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="create-loan-title"
                        className="bg-background max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-xl border shadow-2xl"
                    >
                        <div className="bg-background sticky top-0 z-10 flex items-center justify-between border-b px-6 py-4">
                            <div>
                                <h2 id="create-loan-title" className="text-lg font-semibold">
                                    Create a pawn loan
                                </h2>
                                <p className="text-muted-foreground mt-0.5 text-sm">Enter the customer, item, and loan details.</p>
                            </div>
                            <button
                                type="button"
                                onClick={() => setShowForm(false)}
                                disabled={form.processing}
                                aria-label="Close form"
                                className="text-muted-foreground hover:bg-muted rounded-md p-2"
                            >
                                <X className="size-4" />
                            </button>
                        </div>
                        <form onSubmit={submitLoan} className="space-y-6 p-6">
                            <div>
                                <h3 className="mb-3 text-sm font-semibold">Customer and item</h3>
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <Field label="Customer ID number" name="customer_id_no" error={form.errors.customer_id_no}>
                                        <Input
                                            id="customer_id_no"
                                            value={form.data.customer_id_no}
                                            onChange={(event) => form.setData('customer_id_no', event.target.value)}
                                            required
                                            maxLength={50}
                                            autoFocus
                                        />
                                    </Field>
                                    <Field label="Customer name" name="customer_name" error={form.errors.customer_name}>
                                        <Input
                                            id="customer_name"
                                            value={form.data.customer_name}
                                            onChange={(event) => form.setData('customer_name', event.target.value)}
                                            required
                                            maxLength={100}
                                        />
                                    </Field>
                                    <Field label="Item category" name="item_category" error={form.errors.item_category}>
                                        <select
                                            id="item_category"
                                            value={form.data.item_category}
                                            onChange={(event) => form.setData('item_category', event.target.value)}
                                            className="border-input bg-background focus-visible:ring-ring flex h-10 w-full rounded-md border px-3 py-2 text-sm focus-visible:ring-2 focus-visible:outline-hidden"
                                            required
                                        >
                                            <option value="" disabled>Select a category</option>
                                            <option value="Jewelry">Jewelry</option>
                                            <option value="Electronics">Electronics</option>
                                        </select>
                                    </Field>
                                    <Field label="Item description" name="item_description" error={form.errors.item_description}>
                                        <Input
                                            id="item_description"
                                            value={form.data.item_description}
                                            onChange={(event) => form.setData('item_description', event.target.value)}
                                            placeholder="Describe the item"
                                            required
                                        />
                                    </Field>
                                </div>
                            </div>
                            <div>
                                <h3 className="mb-3 text-sm font-semibold">Loan terms</h3>
                                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    <Field label="Appraised value (PHP)" name="appraised_value" error={form.errors.appraised_value}>
                                        <Input
                                            id="appraised_value"
                                            type="number"
                                            step="0.01"
                                            min="0.01"
                                            value={form.data.appraised_value}
                                            onChange={(event) => form.setData('appraised_value', event.target.value)}
                                            required
                                        />
                                    </Field>
                                    <Field label="Loan amount (PHP)" name="loan_amount" error={form.errors.loan_amount}>
                                        <Input
                                            id="loan_amount"
                                            type="number"
                                            step="0.01"
                                            min="0.01"
                                            max={maxLoan || undefined}
                                            value={form.data.loan_amount}
                                            onChange={(event) => form.setData('loan_amount', event.target.value)}
                                            required
                                        />
                                        <p className="text-muted-foreground text-xs">Maximum 70% of appraisal: {money(maxLoan)}</p>
                                    </Field>
                                    <Field label="Monthly interest rate (%)" name="monthly_interest_rate" error={form.errors.monthly_interest_rate}>
                                        <Input
                                            id="monthly_interest_rate"
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            value={form.data.monthly_interest_rate}
                                            onChange={(event) => form.setData('monthly_interest_rate', event.target.value)}
                                            required
                                        />
                                        <p className="text-muted-foreground text-xs">Estimated interest: {money(estimatedInterest)}</p>
                                    </Field>
                                    <Field label="Loan date" name="loan_date" error={form.errors.loan_date}>
                                        <Input
                                            id="loan_date"
                                            type="date"
                                            value={form.data.loan_date}
                                            onChange={(event) => form.setData('loan_date', event.target.value)}
                                            required
                                        />
                                    </Field>
                                    <Field label="Maturity date" name="maturity_date" error={form.errors.maturity_date}>
                                        <Input
                                            id="maturity_date"
                                            type="date"
                                            min={form.data.loan_date}
                                            value={form.data.maturity_date}
                                            onChange={(event) => form.setData('maturity_date', event.target.value)}
                                            required
                                        />
                                    </Field>
                                    <Field label="Loan status" name="loan_status" error={form.errors.loan_status}>
                                        <select
                                            id="loan_status"
                                            value={form.data.loan_status}
                                            onChange={(event) => form.setData('loan_status', event.target.value)}
                                            className="border-input bg-background focus-visible:ring-ring flex h-10 w-full rounded-md border px-3 py-2 text-sm focus-visible:ring-2 focus-visible:outline-hidden"
                                            required
                                        >
                                            <option value="active">Active</option>
                                            <option value="redeemed">Redeemed</option>
                                            <option value="overdue">Overdue</option>
                                        </select>
                                    </Field>
                                </div>
                            </div>
                            <div className="flex flex-col-reverse gap-3 border-t pt-5 sm:flex-row sm:justify-end">
                                <Button type="button" variant="outline" onClick={() => setShowForm(false)} disabled={form.processing}>
                                    Cancel
                                </Button>
                                <Button type="submit" disabled={form.processing}>
                                    {form.processing ? 'Saving loan…' : 'Save pawn loan'}
                                </Button>
                            </div>
                        </form>
                    </section>
                </div>
            )}
        </AppLayout>
    );
}

function StatCard({
    label,
    value,
    detail,
    icon: Icon,
    highlight = false,
}: {
    label: string;
    value: string;
    detail: string;
    icon: LucideIcon;
    highlight?: boolean;
}) {
    return (
        <article className={`bg-card rounded-xl border p-5 ${highlight ? 'border-amber-300 dark:border-amber-800' : ''}`}>
            <div className="flex items-center justify-between gap-3">
                <p className="text-muted-foreground text-sm font-medium">{label}</p>
                <span
                    className={`rounded-lg p-2 ${highlight ? 'bg-amber-100 text-amber-700 dark:bg-amber-400/10 dark:text-amber-300' : 'bg-muted text-foreground'}`}
                >
                    <Icon className="size-4" />
                </span>
            </div>
            <p className="mt-4 text-2xl font-semibold tracking-tight">{value}</p>
            <p className="text-muted-foreground mt-1 text-xs">{detail}</p>
        </article>
    );
}
