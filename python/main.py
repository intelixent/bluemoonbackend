# ==================== Updated FastAPI Salary Generation System ====================
from fastapi import FastAPI, BackgroundTasks, HTTPException
from fastapi.responses import FileResponse
from pydantic import BaseModel
from datetime import datetime, timedelta
from sqlalchemy import create_engine, Column, Integer, String, Float, Date, DateTime, Numeric, ForeignKey, Index, Text
from sqlalchemy.ext.declarative import declarative_base
from sqlalchemy.orm import sessionmaker, Session
import calendar
import logging
import os
from logging.handlers import RotatingFileHandler
from pathlib import Path
from contextlib import contextmanager
from typing import Optional

# ==================== Logging Configuration ====================
LOG_DIR = Path("logs")
LOG_DIR.mkdir(exist_ok=True)

logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s',
    handlers=[
        RotatingFileHandler(LOG_DIR / 'salary_generation.log', maxBytes=10485760, backupCount=5),
        logging.StreamHandler()
    ]
)

logger = logging.getLogger(__name__)

# ==================== FastAPI App ====================
app = FastAPI(title="Salary Generate")

# ==================== Database Configuration ====================
DATABASE_URL = "mysql+pymysql://root:password@localhost/bluemoon"

engine = create_engine(
    DATABASE_URL,
    pool_size=5,
    max_overflow=10,
    pool_pre_ping=True,
    pool_recycle=3600,
    echo=False
)

SessionLocal = sessionmaker(autocommit=False, autoflush=False, bind=engine)
Base = declarative_base()

# ==================== Pydantic Models ====================
class SalaryGenerateRequest(BaseModel):
    generate_id: Optional[int] = None
    month: int
    year: int
    dep: Optional[str] = None
    emp: Optional[str] = None
    created_by: int

# ==================== SQLAlchemy Models ====================
class EmployeeMaster(Base):
    __tablename__ = "employee_master"
    emp_id = Column(Integer, primary_key=True)
    name = Column(String(255))
    emp_code = Column(String(50))
    pf_status = Column(Integer)
    gross = Column(Float)
    gross_pf_esi = Column(Text)
    status = Column(Integer)
    department = Column(String(100))

class LoginMaster(Base):
    __tablename__ = "login_master"
    user_id = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    role = Column(String(50))
    user_name = Column(String(100))

class HolidaySettings(Base):
    __tablename__ = "holiday_settings"
    sno = Column(Integer, primary_key=True)
    date = Column(Date)

class Attendance(Base):
    __tablename__ = "attendance"
    sno = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    date = Column(Date)
    in_time = Column(String(20))
    out_time = Column(String(20))
    status = Column(Integer)

class AdvanceMaster(Base):
    __tablename__ = "advance_master"
    sno = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    amount = Column(Float)
    adv_date = Column(Date)
    status = Column(Integer)

class OrbMaster(Base):
    __tablename__ = "orb_master"
    sno = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    amount = Column(Float)
    orb_date = Column(Date)
    status = Column(Integer)

class IncrementMaster(Base):
    __tablename__ = "increment_master"
    id = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    amount = Column(Float)
    start_month = Column(String(10))
    start_year = Column(String(10))
    end_month = Column(String(10))
    end_year = Column(String(10))
    status = Column(Integer)

class SalarySlips(Base):
    __tablename__ = "salary_slips"
    sno = Column(Integer, primary_key=True)
    emp_id = Column(Integer)
    month = Column(Integer)
    year = Column(Integer)
    emp_pf = Column(Float)
    empy_pf = Column(Float)
    emp_esi = Column(Float)
    empy_esi = Column(Float)

class GenerateSalaryMaster(Base):
    __tablename__ = "generate_salary_master"
    id = Column(Integer, primary_key=True)
    month = Column(Text)
    year = Column(Text)
    file_name = Column(Text)
    file_path = Column(Text)
    created_by = Column(Integer)
    created_at = Column(DateTime)
    updated_at = Column(DateTime)
    status = Column(Integer, default=0)
    record_count = Column(Integer, default=0)
    total_salary = Column(Numeric(12, 2), default=0)
    total_expenditure = Column(Numeric(12, 2), default=0)

class EmployeeSalaryDetails(Base):
    __tablename__ = "employee_salary_details"

    id = Column(Integer, primary_key=True)
    generation_id = Column(Integer, ForeignKey('generate_salary_master.id', ondelete='CASCADE'), nullable=False)
    salary_month = Column(Integer, nullable=False)
    salary_year = Column(Integer, nullable=False)
    emp_id = Column(Integer, nullable=False)
    name = Column(String(255))
    emp_code = Column(String(50))
    gross_salary = Column(Numeric(10, 2))
    per_day_salary = Column(Numeric(10, 2))
    total_days = Column(Integer)
    total_working_days = Column(Integer)
    lop = Column(Integer)
    extra_working = Column(Integer)
    ea_gross_amount = Column(Numeric(10, 2))
    basic = Column(Numeric(10, 2))
    employee_pf = Column(Numeric(10, 2))
    employer_pf = Column(Numeric(10, 2))
    employee_esi = Column(Numeric(10, 2))
    employer_esi = Column(Numeric(10, 2))
    pf_total = Column(Numeric(10, 2))
    esi_total = Column(Numeric(10, 2))
    ctc_amount = Column(Numeric(10, 2))
    extra_amount = Column(Numeric(10, 2))
    advance = Column(Numeric(10, 2))
    ot_amount = Column(Numeric(10, 2))
    ot_hours = Column(Numeric(8, 2))
    orb = Column(Numeric(10, 2))
    increment = Column(Numeric(10, 2))
    final_salary = Column(Numeric(10, 2))
    company_expenditure = Column(Numeric(10, 2))
    created_at = Column(DateTime, default=datetime.now)
    updated_at = Column(DateTime, default=datetime.now, onupdate=datetime.now)

    __table_args__ = (
        Index('idx_generation_emp', 'generation_id', 'emp_id'),
        Index('idx_emp_id', 'emp_id'),
        Index('idx_month_year_emp', 'salary_month', 'salary_year', 'emp_id'),
    )

class SalarySettings(Base):
    __tablename__ = "salary_settings"

    id = Column(Integer, primary_key=True)
    basic_percent = Column(Text)
    employee_pf_percent = Column(Text)
    employee_esi_percent = Column(Text)
    employer_pf_percent = Column(Text)
    employer_esi_percent = Column(Text)
    updated_at = Column(DateTime)

# ==================== Database Context Manager ====================
@contextmanager
def get_db():
    """Database session context manager"""
    db = SessionLocal()
    try:
        yield db
        db.commit()
    except Exception as e:
        db.rollback()
        logger.error(f"Database error: {str(e)}", exc_info=True)
        raise
    finally:
        db.close()

# ==================== Per-Generation Log Helper ====================
def get_generation_log_path(generate_id: int) -> Path:
    """Return the path for a specific generation's log file."""
    return LOG_DIR / f"salary_generation_{generate_id}.log"


def setup_generation_logger(generate_id: int) -> tuple[logging.Logger, logging.FileHandler]:
    """
    Create (or reset) a dedicated file logger for a single generation run.
    Returns (gen_logger, file_handler) so the caller can remove the handler when done.
    """
    log_path = get_generation_log_path(generate_id)

    # Overwrite the file on every new generation so it always reflects the latest run
    file_handler = logging.FileHandler(log_path, mode='w', encoding='utf-8')
    file_handler.setLevel(logging.DEBUG)
    file_handler.setFormatter(logging.Formatter(
        '%(asctime)s - %(levelname)s - %(message)s'
    ))

    gen_logger = logging.getLogger(f"salary_gen_{generate_id}")
    gen_logger.setLevel(logging.DEBUG)

    # Remove any old handlers (in case of in-process regeneration)
    for h in gen_logger.handlers[:]:
        gen_logger.removeHandler(h)
        h.close()

    gen_logger.addHandler(file_handler)
    # Also propagate to the root logger so the main rotating log still captures everything
    gen_logger.propagate = True

    return gen_logger, file_handler


def teardown_generation_logger(gen_logger: logging.Logger, file_handler: logging.FileHandler):
    """Flush, close and detach the generation-specific file handler."""
    try:
        file_handler.flush()
        file_handler.close()
        gen_logger.removeHandler(file_handler)
    except Exception:
        pass


# ==================== Salary Calculator Class ====================
class SalaryCalculator:
    def __init__(self, month: int, year: int, dep: str = "", emp: str = "", gen_logger: logging.Logger = None):
        self.month = month
        self.year = year
        self.dep = dep
        self.emp = emp
        self.query_date = f"{year}-{month:02d}-01"
        self.numberof_days = calendar.monthrange(year, month)[1]
        # Use the generation-specific logger when provided, fall back to module logger
        self.log = gen_logger if gen_logger else logger
        self.log.info(f"Initialized SalaryCalculator for {month}/{year}, dept={dep}, emp={emp}")

    def get_date_range(self):
        """Get start and end date for the month"""
        from_date = datetime(self.year, self.month, 1)
        to_date = datetime(self.year, self.month, self.numberof_days)
        self.log.debug(f"Date range: {from_date} to {to_date}")
        return from_date, to_date

    def get_sundays(self, from_date, to_date, weekday=6):
        """Get all specific weekdays between dates"""
        dates = []
        current = from_date

        while current.weekday() != weekday:
            current += timedelta(days=1)

        while current <= to_date:
            dates.append(current.strftime('%Y-%m-%d'))
            current += timedelta(days=7)

        self.log.debug(f"Found {len(dates)} days with weekday={weekday}")
        return dates

    def get_holidays(self, db: Session):
        """Get holidays for the month"""
        try:
            holidays = db.query(HolidaySettings).filter(
                HolidaySettings.date >= datetime(self.year, self.month, 1),
                HolidaySettings.date <= datetime(self.year, self.month, self.numberof_days)
            ).all()

            holiday_dates = [h.date.strftime('%Y-%m-%d') for h in holidays]
            self.log.info(f"Found {len(holiday_dates)} holidays for {self.month}/{self.year}")
            return holiday_dates
        except Exception as e:
            self.log.error(f"Error fetching holidays: {str(e)}", exc_info=True)
            return []

    def get_employees(self, db: Session):
        """Get employees based on filters"""
        try:
            query = db.query(EmployeeMaster, LoginMaster).join(
                LoginMaster, LoginMaster.emp_id == EmployeeMaster.emp_id
            ).filter(EmployeeMaster.status != 2)

            if self.emp:
                query = query.filter(EmployeeMaster.emp_id == self.emp)
            elif self.dep:
                query = query.filter(EmployeeMaster.department == self.dep)

            query = query.order_by(EmployeeMaster.emp_code.asc())
            results = query.all()
            self.log.info(f"Found {len(results)} employees to process")

            employees = []
            for emp, login in results:
                employees.append({
                    'emp_id': emp.emp_id,
                    'name': emp.name,
                    'emp_code': emp.emp_code,
                    'pf_status': emp.pf_status,
                    'gross': emp.gross,
                    'gross_pf_esi': emp.gross_pf_esi,
                })

            return employees
        except Exception as e:
            self.log.error(f"Error fetching employees: {str(e)}", exc_info=True)
            raise

    def get_attendance_days(self, db: Session, emp_id: int, office_leave_dates: list):
        """Get attendance days for employee"""
        try:
            query = db.query(Attendance).filter(
                Attendance.emp_id == emp_id,
                Attendance.date >= datetime(self.year, self.month, 1),
                Attendance.date <= datetime(self.year, self.month, self.numberof_days)
            )

            if office_leave_dates:
                query = query.filter(~Attendance.date.in_([
                    datetime.strptime(d, '%Y-%m-%d').date() for d in office_leave_dates
                ]))

            total_days = query.count()
            self.log.debug(f"Employee {emp_id} attendance days: {total_days}")
            return total_days
        except Exception as e:
            self.log.error(f"Error fetching attendance for emp {emp_id}: {str(e)}", exc_info=True)
            return 0

    def check_working_on_dates(self, db: Session, emp_id: int, dates: list):
        """Check if employee worked on specific dates"""
        if not dates:
            return []

        try:
            date_objects = [datetime.strptime(d, '%Y-%m-%d').date() for d in dates]

            attendance_records = db.query(Attendance).filter(
                Attendance.emp_id == emp_id,
                Attendance.date.in_(date_objects)
            ).all()

            working_dates = [att.date.strftime('%Y-%m-%d') for att in attendance_records]
            self.log.debug(f"Employee {emp_id} worked on {len(working_dates)} special dates")
            return working_dates
        except Exception as e:
            self.log.error(f"Error checking working dates for emp {emp_id}: {str(e)}", exc_info=True)
            return []

    def get_advance(self, db: Session, emp_id: int):
        """Get advance amount for employee"""
        try:
            result = db.query(AdvanceMaster).filter(
                AdvanceMaster.status == 1,
                AdvanceMaster.emp_id == emp_id,
                AdvanceMaster.adv_date >= datetime(self.year, self.month, 1),
                AdvanceMaster.adv_date <= datetime(self.year, self.month, self.numberof_days)
            ).all()

            total = sum(r.amount or 0.0 for r in result)
            return float(total)
        except Exception as e:
            self.log.error(f"Error fetching advance for emp {emp_id}: {str(e)}", exc_info=True)
            return 0.0

    def get_orb(self, db: Session, emp_id: int):
        """Get ORB amount for employee"""
        try:
            result = db.query(OrbMaster).filter(
                OrbMaster.status == 0,
                OrbMaster.emp_id == emp_id,
                OrbMaster.orb_date >= datetime(self.year, self.month, 1),
                OrbMaster.orb_date <= datetime(self.year, self.month, self.numberof_days)
            ).all()

            total = sum(r.amount or 0.0 for r in result)
            return float(total)
        except Exception as e:
            self.log.error(f"Error fetching ORB for emp {emp_id}: {str(e)}", exc_info=True)
            return 0.0

    def get_ot_details(self, db: Session, emp_id: int):
        """Calculate overtime hours"""
        try:
            from_date, to_date = self.get_date_range()

            attendance_records = db.query(Attendance).filter(
                Attendance.emp_id == emp_id,
                Attendance.status == 0,
                Attendance.date >= from_date.date(),
                Attendance.date <= to_date.date(),
                Attendance.in_time.isnot(None),
                Attendance.out_time.isnot(None),
                Attendance.in_time != '',
                Attendance.out_time != ''
            ).all()

            total_ot_hrs = 0.0
            for record in attendance_records:
                try:
                    in_time = record.in_time
                    out_time = record.out_time
                    date = record.date

                    if isinstance(in_time, str):
                        time_parts = in_time.split(':')
                        in_time = datetime.strptime(in_time, '%H:%M:%S').time() if len(time_parts) == 3 else datetime.strptime(in_time, '%H:%M').time()

                    if isinstance(out_time, str):
                        time_parts = out_time.split(':')
                        out_time = datetime.strptime(out_time, '%H:%M:%S').time() if len(time_parts) == 3 else datetime.strptime(out_time, '%H:%M').time()

                    in_datetime = datetime.combine(date, in_time)
                    out_datetime = datetime.combine(date, out_time)

                    diff_hours = (out_datetime - in_datetime).total_seconds() / 3600

                    if diff_hours < 0:
                        diff_hours += 24

                    if diff_hours > 9:
                        ot_hrs = int(diff_hours) - 9
                        total_ot_hrs += ot_hrs

                except Exception as e:
                    self.log.warning(f"Error parsing time for emp_id {emp_id} on {date}: {str(e)}")
                    continue

            self.log.debug(f"Employee {emp_id} total OT hours: {total_ot_hrs}")
            return {'total_ot_hrs': total_ot_hrs, 'total_ot_days': 0}
        except Exception as e:
            self.log.error(f"Error calculating OT for emp {emp_id}: {str(e)}", exc_info=True)
            return {'total_ot_hrs': 0.0, 'total_ot_days': 0}

    def get_increment(self, db: Session, emp_id: int):
        """Get increment amount for employee"""
        try:
            increments = db.query(IncrementMaster).filter(
                IncrementMaster.status == 0,
                IncrementMaster.emp_id == emp_id
            ).order_by(IncrementMaster.id.desc()).all()

            for inc in increments:
                try:
                    start_year = int(inc.start_year)
                    start_month = int(inc.start_month)
                    end_year = int(inc.end_year)
                    end_month = int(inc.end_month)

                    if ((self.year > start_year or (self.year == start_year and self.month >= start_month)) and
                        (self.year < end_year or (self.year == end_year and self.month <= end_month))):
                        return float(inc.amount)
                except:
                    continue

            return 0.0
        except Exception as e:
            self.log.error(f"Error fetching increment for emp {emp_id}: {str(e)}", exc_info=True)
            return 0.0

    def check_sat_mon_salary(self, db: Session, days: list, emp_id: int, day_type: str):
        """Check Saturday/Monday salary deductions"""
        salary_cut_days = []

        try:
            for day in days:
                day_date = datetime.strptime(day, '%Y-%m-%d').date()
                is_holiday = db.query(HolidaySettings).filter(
                    HolidaySettings.date == day_date
                ).first()

                if is_holiday:
                    continue

                is_working = db.query(Attendance).filter(
                    Attendance.emp_id == emp_id,
                    Attendance.date == day_date
                ).first()

                if not is_working:
                    if day_type == "sat":
                        next_day = (datetime.strptime(day, '%Y-%m-%d') + timedelta(days=1)).date()
                    else:
                        next_day = (datetime.strptime(day, '%Y-%m-%d') - timedelta(days=1)).date()

                    adjacent_work = db.query(Attendance).filter(
                        Attendance.emp_id == emp_id,
                        Attendance.date == next_day
                    ).first()

                    if not adjacent_work:
                        salary_cut_days.append(next_day.strftime('%Y-%m-%d'))

            return salary_cut_days
        except Exception as e:
            self.log.error(f"Error checking {day_type} salary for emp {emp_id}: {str(e)}", exc_info=True)
            return []

    async def generate_salary_data(self, db: Session, generation_id: int):
        """Main calculation logic and store in database"""
        self.log.info(f"Starting salary generation for {self.month}/{self.year} with generation_id={generation_id}")

        try:
            from_date, to_date = self.get_date_range()

            sundays = self.get_sundays(from_date, to_date, 6)
            sat_days = self.get_sundays(from_date, to_date, 5)
            mon_days = self.get_sundays(from_date, to_date, 0)
            holidays = self.get_holidays(db)

            office_leave_dates = list(set(sundays + holidays))
            office_working_days = self.numberof_days - len(sundays) - len(holidays)

            self.log.info(f"Office working days: {office_working_days}, Leave dates: {len(office_leave_dates)}")

            employees = self.get_employees(db)
            salary_records = []
            total_salary = 0
            total_expenditure = 0

            settings_row = db.query(SalarySettings).order_by(SalarySettings.id.asc()).first()
            basic_percent = float(settings_row.basic_percent) if (settings_row and settings_row.basic_percent) else 75.0
            emp_pf_percent = float(settings_row.employee_pf_percent) if (settings_row and settings_row.employee_pf_percent) else 12.0
            emp_esi_percent = float(settings_row.employee_esi_percent) if (settings_row and settings_row.employee_esi_percent) else 0.75
            empy_pf_percent = float(settings_row.employer_pf_percent) if (settings_row and settings_row.employer_pf_percent) else 13.0
            empy_esi_percent = float(settings_row.employer_esi_percent) if (settings_row and settings_row.employer_esi_percent) else 3.24

            for idx, emp in enumerate(employees, 1):
                emp_id = emp['emp_id']
                self.log.info(f"Processing employee {idx}/{len(employees)}: {emp['name']} (ID: {emp_id})")

                try:
                    existing_record = db.query(EmployeeSalaryDetails).filter(
                        EmployeeSalaryDetails.emp_id == emp_id,
                        EmployeeSalaryDetails.salary_month == self.month,
                        EmployeeSalaryDetails.salary_year == self.year,
                        EmployeeSalaryDetails.generation_id != generation_id
                    ).first()

                    if existing_record:
                        self.log.warning(f"Salary already exists for emp {emp_id} for {self.month}/{self.year} in another generation. Skipping.")
                        continue

                    gross = float(emp['gross']) if emp['gross'] is not None else 0.0
                    per_day_gross = gross / self.numberof_days

                    act_working_days = self.get_attendance_days(db, emp_id, office_leave_dates)

                    if act_working_days == 0:
                        self.log.warning(f"Employee {emp_id} has 0 attendance days, skipping")
                        continue

                    sat_deductions = self.check_sat_mon_salary(db, sat_days, emp_id, 'sat')
                    mon_deductions = self.check_sat_mon_salary(db, mon_days, emp_id, 'mon')
                    additional_lop = list(set(sat_deductions + mon_deductions))

                    lop = office_working_days - act_working_days + len(additional_lop)
                    total_working_days = self.numberof_days - lop

                    sunday_working = self.check_working_on_dates(db, emp_id, sundays)
                    holiday_working = self.check_working_on_dates(db, emp_id, holidays)
                    extra_days = len(sunday_working) + len(holiday_working)

                    e_gross_amount = round(per_day_gross * (self.numberof_days - lop), 2)
                    extra_working_amount = round(per_day_gross * extra_days, 2)

                    pf_status = int(emp['pf_status']) if emp['pf_status'] is not None else 0

                    if pf_status == 1:
                        pf_esi_gross = float(emp['gross_pf_esi']) if emp.get('gross_pf_esi') else 0.0
                        basic = (basic_percent / 100) * pf_esi_gross
                        slip_result = db.query(SalarySlips).filter(
                            SalarySlips.emp_id == emp_id,
                            SalarySlips.month == self.month,
                            SalarySlips.year == self.year
                        ).first()

                        if slip_result:
                            employee_pf = float(slip_result.emp_pf)
                            employer_pf = float(slip_result.empy_pf)
                            employee_esi = float(slip_result.emp_esi)
                            employer_esi = float(slip_result.empy_esi)
                        else:
                            employee_pf = round((emp_pf_percent / 100) * basic, 2)
                            employer_pf = round((empy_pf_percent / 100) * basic, 2)
                            employee_esi = round((emp_esi_percent / 100) * pf_esi_gross, 2)
                            employer_esi = round((empy_esi_percent / 100) * pf_esi_gross, 2)

                        total_pf = round(employee_pf + employer_pf, 2)
                        total_esi = round(employee_esi + employer_esi, 2)
                        take_home = round(e_gross_amount - (employee_pf + employee_esi), 2)
                    else:
                        basic = (basic_percent / 100) * e_gross_amount
                        employee_pf = employer_pf = employee_esi = employer_esi = 0.0
                        total_pf = total_esi = 0.0
                        take_home = round(e_gross_amount, 2)

                    total_ctc = take_home + extra_working_amount

                    ot_details = self.get_ot_details(db, emp_id)
                    total_ot_hrs = ot_details['total_ot_hrs'] if ot_details else 0
                    per_hr_salary = per_day_gross / 9
                    total_ot_hrs_amount = round(total_ot_hrs * per_hr_salary, 1)

                    advance_amount = self.get_advance(db, emp_id)
                    orb_amount = self.get_orb(db, emp_id)
                    increment_amount_base = self.get_increment(db, emp_id)

                    if increment_amount_base:
                        per_day_inc = increment_amount_base / self.numberof_days
                        increment_amount = round(per_day_inc * (self.numberof_days - lop), 2)
                    else:
                        increment_amount = 0.0

                    if pf_status == 1:
                        expenditure = round(
                            e_gross_amount + employer_esi + employer_pf + extra_working_amount + total_ot_hrs_amount, 1
                        )
                    else:
                        expenditure = round(
                            e_gross_amount + extra_working_amount + total_ot_hrs_amount, 1
                        )

                    final_salary = total_ctc + total_ot_hrs_amount + orb_amount + increment_amount - advance_amount
                    final_expenditure = expenditure + orb_amount + increment_amount

                    salary_detail = EmployeeSalaryDetails(
                        generation_id=generation_id,
                        salary_month=self.month,
                        salary_year=self.year,
                        emp_id=emp_id,
                        name=emp['name'],
                        emp_code=emp['emp_code'],
                        gross_salary=gross,
                        per_day_salary=round(per_day_gross, 2),
                        total_days=self.numberof_days,
                        total_working_days=total_working_days,
                        lop=lop,
                        extra_working=extra_days,
                        ea_gross_amount=e_gross_amount,
                        basic=round(basic, 2),
                        employee_pf=round(employee_pf, 2),
                        employer_pf=round(employer_pf, 2),
                        employee_esi=round(employee_esi, 2),
                        employer_esi=round(employer_esi, 2),
                        pf_total=total_pf,
                        esi_total=total_esi,
                        ctc_amount=take_home,
                        extra_amount=extra_working_amount,
                        advance=advance_amount,
                        ot_amount=total_ot_hrs_amount,
                        ot_hours=round(total_ot_hrs, 2),
                        orb=orb_amount,
                        increment=increment_amount,
                        final_salary=round(final_salary, 2),
                        company_expenditure=round(final_expenditure, 2)
                    )

                    salary_records.append(salary_detail)
                    total_salary += final_salary
                    total_expenditure += final_expenditure

                    self.log.info(f"Successfully processed employee {emp_id} | Final Salary: {round(final_salary, 2)}")

                except Exception as e:
                    self.log.error(f"Error processing employee {emp_id}: {str(e)}", exc_info=True)
                    continue

            self.log.info(f"Salary generation complete. Processed {len(salary_records)} employees")
            self.log.info(f"Total Salary: {round(total_salary, 2)} | Total Expenditure: {round(total_expenditure, 2)}")
            return salary_records, total_salary, total_expenditure

        except Exception as e:
            self.log.error(f"Fatal error in salary generation: {str(e)}", exc_info=True)
            raise

# ==================== Background Task ====================
async def generate_salary_background(generate_id: int, month: int, year: int, dep: str, emp: str):
    """Background task to generate and store salary data"""
    logger.info(f"Starting background salary generation for ID: {generate_id}")

    # Set up the per-generation log file (overwrites any previous run for this ID)
    gen_logger, file_handler = setup_generation_logger(generate_id)
    gen_logger.info(f"========== Salary Generation Started ==========")
    gen_logger.info(f"Generation ID : {generate_id}")
    gen_logger.info(f"Period        : {month}/{year}")
    gen_logger.info(f"Department    : {dep or 'All'}")
    gen_logger.info(f"Employee      : {emp or 'All'}")
    gen_logger.info(f"Triggered at  : {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
    gen_logger.info(f"================================================")

    try:
        with get_db() as db:
            record = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).first()

            if record:
                record.status = 1
                record.updated_at = datetime.now()
                db.commit()
                gen_logger.info(f"Updated status to processing for ID: {generate_id}")

            db.query(EmployeeSalaryDetails).filter(
                EmployeeSalaryDetails.generation_id == generate_id
            ).delete()
            db.commit()
            gen_logger.info(f"Deleted existing salary details for generation ID: {generate_id}")

        with get_db() as db:
            calculator = SalaryCalculator(month, year, dep, emp, gen_logger=gen_logger)
            salary_records, total_salary, total_expenditure = await calculator.generate_salary_data(db, generate_id)

            if not salary_records:
                raise Exception("No salary data generated")

            gen_logger.info(f"Generated {len(salary_records)} salary records")

            for record in salary_records:
                db.add(record)

            master = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).first()

            if master:
                master.status = 0  # Complete
                master.record_count = len(salary_records)
                master.total_salary = total_salary
                master.total_expenditure = total_expenditure
                master.updated_at = datetime.now()

            db.commit()
            gen_logger.info(f"========== Generation COMPLETED Successfully ==========")
            gen_logger.info(f"Employees Processed : {len(salary_records)}")
            gen_logger.info(f"Total Salary        : {round(total_salary, 2)}")
            gen_logger.info(f"Total Expenditure   : {round(total_expenditure, 2)}")
            gen_logger.info(f"Completed at        : {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
            gen_logger.info(f"======================================================")

    except Exception as e:
        gen_logger.error(f"========== Generation FAILED ==========")
        gen_logger.error(f"Error: {str(e)}", exc_info=True)
        gen_logger.error(f"Failed at: {datetime.now().strftime('%Y-%m-%d %H:%M:%S')}")
        gen_logger.error(f"=======================================")
        logger.error(f"Error generating salary for ID {generate_id}: {str(e)}", exc_info=True)

        try:
            with get_db() as db:
                record = db.query(GenerateSalaryMaster).filter(
                    GenerateSalaryMaster.id == generate_id
                ).first()

                if record:
                    record.status = 2
                    record.updated_at = datetime.now()
                    db.commit()
                    gen_logger.info(f"Updated status to failed for ID: {generate_id}")
        except Exception as db_error:
            gen_logger.error(f"Failed to update error status in database: {str(db_error)}", exc_info=True)

    finally:
        # Always flush and close the generation log handler
        teardown_generation_logger(gen_logger, file_handler)


# ==================== API Endpoints ====================

@app.post("/api/check-salary-exists")
async def check_salary_exists(request: SalaryGenerateRequest):
    """Check if salary already exists for month/year"""
    logger.info(f"Checking if salary exists for month={request.month}, year={request.year}")

    try:
        with get_db() as db:
            record = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.month == str(request.month),
                GenerateSalaryMaster.year == str(request.year),
                GenerateSalaryMaster.status == 0
            ).first()

            if record:
                log_path = get_generation_log_path(record.id)
                logger.info(f"Salary already exists for {request.month}/{request.year} with ID: {record.id}")

                return {
                    "exists": True,
                    "generate_id": record.id,
                    "status": record.status,
                    "record_count": record.record_count,
                    "total_salary": float(record.total_salary) if record.total_salary else 0,
                    "total_expenditure": float(record.total_expenditure) if record.total_expenditure else 0,
                    "has_log": log_path.exists()
                }
            else:
                return {"exists": False}

    except Exception as e:
        logger.error(f"Error checking salary existence: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Internal server error: {str(e)}")


@app.post("/api/generate-salary")
async def generate_salary(request: SalaryGenerateRequest, background_tasks: BackgroundTasks):
    """Trigger salary generation"""
    logger.info(f"Received salary generation request: generate_id={request.generate_id}, month={request.month}, year={request.year}")

    try:
        if request.month < 1 or request.month > 12:
            raise HTTPException(status_code=400, detail="Invalid month. Must be between 1 and 12")

        if request.year < 2000 or request.year > 2100:
            raise HTTPException(status_code=400, detail="Invalid year")

        if request.generate_id:
            generate_id = request.generate_id
        else:
            with get_db() as db:
                existing = db.query(GenerateSalaryMaster).filter(
                    GenerateSalaryMaster.month == str(request.month),
                    GenerateSalaryMaster.year == str(request.year)
                ).first()

                if existing:
                    generate_id = existing.id
                else:
                    new_record = GenerateSalaryMaster(
                        month=str(request.month),
                        year=str(request.year),
                        created_by=request.created_by,
                        created_at=datetime.now(),
                        status=1
                    )
                    db.add(new_record)
                    db.commit()
                    db.refresh(new_record)
                    generate_id = new_record.id
                    logger.info(f"Created salary generation record with ID: {generate_id}")

        background_tasks.add_task(
            generate_salary_background,
            generate_id,
            request.month,
            request.year,
            request.dep or "",
            request.emp or ""
        )

        logger.info(f"Background task added for generation ID: {generate_id}")

        return {
            "success": True,
            "message": "Salary generation started",
            "generate_id": generate_id
        }

    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error in generate_salary endpoint: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Internal server error: {str(e)}")


@app.get("/api/salary-status/{generate_id}")
async def get_salary_status(generate_id: int):
    """Check salary generation status"""
    try:
        with get_db() as db:
            record = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).first()

            if not record:
                raise HTTPException(status_code=404, detail="Generation record not found")

            status_map = {0: "Complete", 1: "Processing", 2: "Failed"}
            log_path = get_generation_log_path(generate_id)

            return {
                "id": record.id,
                "month": int(record.month),
                "year": int(record.year),
                "status": status_map.get(record.status, "Unknown"),
                "status_code": record.status,
                "record_count": record.record_count,
                "total_salary": float(record.total_salary) if record.total_salary else 0,
                "total_expenditure": float(record.total_expenditure) if record.total_expenditure else 0,
                "created_at": record.created_at.isoformat() if record.created_at else None,
                "updated_at": record.updated_at.isoformat() if record.updated_at else None,
                "has_log": log_path.exists()
            }

    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error in get_salary_status endpoint: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Internal server error: {str(e)}")


@app.get("/api/download-salary-log/{generate_id}")
async def download_salary_log(generate_id: int):
    """
    Download the generation-specific log file for a given generation ID.
    The file is always overwritten on regeneration, so this always returns
    the log from the most recent run.
    """
    log_path = get_generation_log_path(generate_id)

    if not log_path.exists():
        raise HTTPException(
            status_code=404,
            detail=f"Log file not found for generation ID {generate_id}. "
                   "The generation may not have been run yet or the log was deleted."
        )

    # Derive a friendly filename using the month/year from the DB
    try:
        with get_db() as db:
            record = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).first()
            if record:
                friendly_name = f"salary_log_{record.month}_{record.year}_gen{generate_id}.log"
            else:
                friendly_name = f"salary_log_gen{generate_id}.log"
    except Exception:
        friendly_name = f"salary_log_gen{generate_id}.log"

    return FileResponse(
        path=str(log_path),
        media_type="text/plain",
        filename=friendly_name
    )


@app.get("/api/salary-details/{generate_id}")
async def get_salary_details(generate_id: int, skip: int = 0, limit: int = 100):
    """Get salary details for a generation"""
    try:
        with get_db() as db:
            generation = db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).first()

            if not generation:
                raise HTTPException(status_code=404, detail="Generation record not found")

            details = db.query(EmployeeSalaryDetails).filter(
                EmployeeSalaryDetails.generation_id == generate_id
            ).offset(skip).limit(limit).all()

            total = db.query(EmployeeSalaryDetails).filter(
                EmployeeSalaryDetails.generation_id == generate_id
            ).count()

            result = []
            for detail in details:
                result.append({
                    "id": detail.id,
                    "emp_id": detail.emp_id,
                    "name": detail.name,
                    "emp_code": detail.emp_code,
                    "gross_salary": float(detail.gross_salary) if detail.gross_salary else 0,
                    "per_day_salary": float(detail.per_day_salary) if detail.per_day_salary else 0,
                    "total_days": detail.total_days,
                    "total_working_days": detail.total_working_days,
                    "lop": detail.lop,
                    "extra_working": detail.extra_working,
                    "ea_gross_amount": float(detail.ea_gross_amount) if detail.ea_gross_amount else 0,
                    "basic": float(detail.basic) if detail.basic else 0,
                    "employee_pf": float(detail.employee_pf) if detail.employee_pf else 0,
                    "employer_pf": float(detail.employer_pf) if detail.employer_pf else 0,
                    "employee_esi": float(detail.employee_esi) if detail.employee_esi else 0,
                    "employer_esi": float(detail.employer_esi) if detail.employer_esi else 0,
                    "pf_total": float(detail.pf_total) if detail.pf_total else 0,
                    "esi_total": float(detail.esi_total) if detail.esi_total else 0,
                    "ctc_amount": float(detail.ctc_amount) if detail.ctc_amount else 0,
                    "extra_amount": float(detail.extra_amount) if detail.extra_amount else 0,
                    "advance": float(detail.advance) if detail.advance else 0,
                    "ot_amount": float(detail.ot_amount) if detail.ot_amount else 0,
                    "ot_hours": float(detail.ot_hours) if detail.ot_hours else 0,
                    "orb": float(detail.orb) if detail.orb else 0,
                    "increment": float(detail.increment) if detail.increment else 0,
                    "final_salary": float(detail.final_salary) if detail.final_salary else 0,
                    "company_expenditure": float(detail.company_expenditure) if detail.company_expenditure else 0
                })

            return {
                "success": True,
                "generation_id": generate_id,
                "total": total,
                "skip": skip,
                "limit": limit,
                "data": result
            }

    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Error in get_salary_details endpoint: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Internal server error: {str(e)}")


@app.get("/api/salary-history")
async def get_salary_history(limit: int = 50, offset: int = 0):
    """Get salary generation history"""
    try:
        with get_db() as db:
            total = db.query(GenerateSalaryMaster).count()

            records = db.query(GenerateSalaryMaster).order_by(
                GenerateSalaryMaster.created_at.desc()
            ).limit(limit).offset(offset).all()

            status_map = {0: "Complete", 1: "Processing", 2: "Failed"}

            history = []
            for record in records:
                log_path = get_generation_log_path(record.id)
                history.append({
                    "id": record.id,
                    "month": int(record.month),
                    "year": int(record.year),
                    "status": status_map.get(record.status, "Unknown"),
                    "status_code": record.status,
                    "record_count": record.record_count,
                    "total_salary": float(record.total_salary) if record.total_salary else 0,
                    "total_expenditure": float(record.total_expenditure) if record.total_expenditure else 0,
                    "created_at": record.created_at.isoformat() if record.created_at else None,
                    "updated_at": record.updated_at.isoformat() if record.updated_at else None,
                    "has_log": log_path.exists()
                })

            return {
                "success": True,
                "total": total,
                "limit": limit,
                "offset": offset,
                "data": history
            }

    except Exception as e:
        logger.error(f"Error in get_salary_history endpoint: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Internal server error: {str(e)}")


@app.delete("/api/delete-salary/{generate_id}")
async def delete_salary_generation(generate_id: int):
    """Delete a salary generation and all related records"""
    try:
        with get_db() as db:
            # Delete related salary details
            db.query(EmployeeSalaryDetails).filter(
                EmployeeSalaryDetails.generation_id == generate_id
            ).delete()

            db.query(GenerateSalaryMaster).filter(
                GenerateSalaryMaster.id == generate_id
            ).delete()

            db.commit()

        # Also delete the generation-specific log file
        log_path = get_generation_log_path(generate_id)
        if log_path.exists():
            log_path.unlink()
            logger.info(f"Deleted log file for generation ID: {generate_id}")

        logger.info(f"Successfully deleted salary generation ID: {generate_id}")
        return {"success": True, "message": "Salary generation deleted successfully"}

    except Exception as e:
        logger.error(f"Error deleting salary generation {generate_id}: {str(e)}", exc_info=True)
        raise HTTPException(status_code=500, detail=f"Failed to delete: {str(e)}")


@app.get("/health")
async def health_check():
    """Health check endpoint"""
    try:
        with get_db() as db:
            from sqlalchemy import text
            db.execute(text("SELECT 1"))

        return {
            "status": "healthy",
            "timestamp": datetime.now().isoformat(),
            "database": "connected"
        }
    except Exception as e:
        logger.error(f"Health check failed: {str(e)}", exc_info=True)
        raise HTTPException(status_code=503, detail="Service unavailable")


@app.on_event("startup")
async def startup_event():
    """Application startup event"""
    logger.info("=" * 50)
    logger.info("Starting Salary Generate")
    logger.info(f"Log directory: {LOG_DIR.absolute()}")
    logger.info("=" * 50)

    try:
        with get_db() as db:
            from sqlalchemy import text
            db.execute(text("SELECT 1"))
        logger.info("Database connection successful")
    except Exception as e:
        logger.error(f"Database connection failed: {str(e)}", exc_info=True)
        raise


@app.on_event("shutdown")
async def shutdown_event():
    """Application shutdown event"""
    logger.info("=" * 50)
    logger.info("Shutting down Salary Generate")
    logger.info("=" * 50)
    engine.dispose()
    logger.info("Database connections closed")


if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)